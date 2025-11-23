<?php
return [
    'search' => 'SpareParts@SparePartsController@search',
    'spare-parts/{oem}' => 'SpareParts@SparePartsController@detail',
    'api/spare-parts/search' => 'SpareParts@SparePartsController@apiSearch'
];
?>