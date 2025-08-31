<?php

namespace Waaz\OpengraphBundle\Structure;

use PHPCR\NodeInterface;
use Sulu\Component\Content\Extension\AbstractExtension;
use Sulu\Component\Content\Extension\ExportExtensionInterface;

class OpengraphStructureExtension extends AbstractExtension implements ExportExtensionInterface
{
  /**
   * name of structure extension.
   */
  const FAQ_EXTENSION_NAME = 'faq';

  protected $properties = [
    'title',
    'blocks',
  ];

  protected $name = self::FAQ_EXTENSION_NAME;

  protected $additionalPrefix = 'waaz_faq';

  public function save(NodeInterface $node, $data, $webspaceKey, $languageCode)
  {
    $this->setLanguageCode($languageCode, 'i18n', null);

    $this->saveProperty($node, $data, 'title');
    $this->saveProperty($node, $data, 'blocks');
  }

  public function load(NodeInterface $node, $webspaceKey, $languageCode)
  {
    return [
      'title' => $this->loadProperty($node, 'title'),
      'blocks' => $this->loadProperty($node, 'blocks'),
    ];
  }

  public function export($properties, $format = null)
  {
    $data = [];
    foreach ($properties as $key => $property) {
      $value = $property;
      if (\is_bool($value)) {
        $value = (int) $value;
      }

      $data[$key] = [
        'name' => $key,
        'value' => $value,
        'type' => '',
      ];
    }

    return $data;
  }

  public function import(NodeInterface $node, $data, $webspaceKey, $languageCode, $format)
  {
    $this->setLanguageCode($languageCode, 'i18n', null);

    $this->save($node, $data, $webspaceKey, $languageCode);
  }

  public function getImportPropertyNames()
  {
    return $this->properties;
  }
}
