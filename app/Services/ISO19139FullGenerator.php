<?php

namespace App\Services;

use App\Models\MetadataRecord;
use DOMDocument;

class ISO19139FullGenerator
{
    public function generate(MetadataRecord $record): string
    {
        $doc = new DOMDocument('1.0','UTF-8');
        $doc->formatOutput = true;

        $root = $doc->createElementNS(
            'http://www.isotc211.org/2005/gmd',
            'gmd:MD_Metadata'
        );

        $root->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:gco','http://www.isotc211.org/2005/gco');
        $root->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:gml','http://www.opengis.net/gml');
        $root->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:xlink','http://www.w3.org/1999/xlink');

        $doc->appendChild($root);

        // File Identifier
        $fileId = $doc->createElement('gmd:fileIdentifier');
        $fileId->appendChild(
            $doc->createElement('gco:CharacterString', $record->file_identifier ?? $record->uuid)
        );
        $root->appendChild($fileId);

        // CRS
        if ($record->dataSpasial?->srs) {
            $ref = $doc->createElement('gmd:referenceSystemInfo');
            $mdRef = $doc->createElement('gmd:MD_ReferenceSystem');
            $refId = $doc->createElement('gmd:referenceSystemIdentifier');
            $rs = $doc->createElement('gmd:RS_Identifier');
            $code = $doc->createElement('gmd:code');
            $code->appendChild(
                $doc->createElement('gco:CharacterString',$record->dataSpasial->srs)
            );
            $rs->appendChild($code);
            $refId->appendChild($rs);
            $mdRef->appendChild($refId);
            $ref->appendChild($mdRef);
            $root->appendChild($ref);
        }

        // Bounding Box
        if ($record->dataSpasial?->bbox) {
            $bbox = $record->dataSpasial->bbox;

            $extent = $doc->createElement('gmd:identificationInfo');
            $mdData = $doc->createElement('gmd:MD_DataIdentification');

            $extentNode = $doc->createElement('gmd:extent');
            $exExtent = $doc->createElement('gmd:EX_Extent');
            $geoElem = $doc->createElement('gmd:geographicElement');
            $geoBBox = $doc->createElement('gmd:EX_GeographicBoundingBox');

            foreach ($bbox as $key => $value) {
                $node = $doc->createElement("gmd:$key");
                $node->appendChild(
                    $doc->createElement('gco:Decimal',$value)
                );
                $geoBBox->appendChild($node);
            }

            $geoElem->appendChild($geoBBox);
            $exExtent->appendChild($geoElem);
            $extentNode->appendChild($exExtent);
            $mdData->appendChild($extentNode);
            $extent->appendChild($mdData);
            $root->appendChild($extent);
        }

        // Data Quality + Lineage
        if ($record->quality?->lineage) {
            $dqInfo = $doc->createElement('gmd:dataQualityInfo');
            $dqData = $doc->createElement('gmd:DQ_DataQuality');
            $lineage = $doc->createElement('gmd:lineage');
            $liLineage = $doc->createElement('gmd:LI_Lineage');
            $statement = $doc->createElement('gmd:statement');
            $statement->appendChild(
                $doc->createElement('gco:CharacterString',$record->quality->lineage)
            );
            $liLineage->appendChild($statement);
            $lineage->appendChild($liLineage);
            $dqData->appendChild($lineage);
            $dqInfo->appendChild($dqData);
            $root->appendChild($dqInfo);
        }

        // Distribution
        if ($record->distribution?->distribution_format) {
            $distInfo = $doc->createElement('gmd:distributionInfo');
            $mdDist = $doc->createElement('gmd:MD_Distribution');
            $format = $doc->createElement('gmd:distributionFormat');
            $mdFormat = $doc->createElement('gmd:MD_Format');
            $name = $doc->createElement('gmd:name');
            $name->appendChild(
                $doc->createElement('gco:CharacterString',$record->distribution->distribution_format)
            );
            $mdFormat->appendChild($name);
            $format->appendChild($mdFormat);
            $mdDist->appendChild($format);
            $distInfo->appendChild($mdDist);
            $root->appendChild($distInfo);
        }

        return $doc->saveXML();
    }
}