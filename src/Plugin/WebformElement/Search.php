<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;

/**
 * Provides a 'search' element.
 */
#[WebformElement(
  id: 'search',
  api: 'https://api.drupal.org/api/drupal/core!lib!Drupal!Core!Render!Element!Search.php/class/Search',
  label: new TranslatableMarkup('Search'),
  category: new TranslatableMarkup('Advanced elements'),
  description: new TranslatableMarkup('Provides form element for entering a search phrase.')
)]
class Search extends TextBase {

  /**
   * {@inheritdoc}
   */
  protected function defineDefaultProperties() {
    $properties = parent::defineDefaultProperties();
    unset(
      $properties['format_items'],
      $properties['format_items_html'],
      $properties['format_items_text']
    );
    return $properties;
  }

}
