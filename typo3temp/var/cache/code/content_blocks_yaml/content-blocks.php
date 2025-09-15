<?php
return array (
  'company/news-teaser' => 
  array (
    'name' => 'company/news-teaser',
    'yaml' => 
    array (
      'name' => 'company/news-teaser',
      'typeName' => 'company_newsteaser',
      'group' => 'common',
      'prefixFields' => true,
      'prefixType' => 'full',
      'fields' => 
      array (
        0 => 
        array (
          'identifier' => 'header',
          'useExistingField' => true,
        ),
        1 => 
        array (
          'identifier' => 'subheader',
          'label' => 'Subheader',
          'type' => 'Text',
        ),
        2 => 
        array (
          'identifier' => 'description',
          'label' => 'Description',
          'type' => 'Textarea',
        ),
        3 => 
        array (
          'identifier' => 'image',
          'label' => 'Teaser Image',
          'type' => 'File',
          'maxItems' => 1,
        ),
      ),
      'table' => 'tt_content',
      'typeField' => 'CType',
    ),
    'icon' => 
    array (
      'iconPath' => 'EXT:my_site/ContentBlocks/ContentElements/news-teaser/Assets/Icon.svg',
      'iconProvider' => 'TYPO3\\CMS\\Core\\Imaging\\IconProvider\\SvgIconProvider',
      'iconIdentifier' => 'tt_content-company_newsteaser-116cf86',
    ),
    'iconHideInMenu' => 
    array (
      'iconPath' => '',
      'iconProvider' => '',
      'iconIdentifier' => '',
    ),
    'hostExtension' => 'my_site',
    'extPath' => 'EXT:my_site/ContentBlocks/ContentElements/news-teaser',
  ),
);
#