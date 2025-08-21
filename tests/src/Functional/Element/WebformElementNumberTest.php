<?php

namespace Drupal\Tests\webform\Functional\Element;

use Drupal\webform\Entity\Webform;

/**
 * Tests for number element.
 *
 * @group webform
 */
class WebformElementNumberTest extends WebformElementBrowserTestBase {

  /**
   * Webforms to load.
   *
   * @var array
   */
  protected static $testWebforms = ['test_element_number'];

  /**
   * Tests element number.
   */
  public function testElementNumber() {
    $assert_session = $this->assertSession();

    $webform = Webform::load('test_element_number');

    /* Validate */

    // Check that leading zeros are not trimmed by default.
    $this->postSubmission($webform);
    $assert_session->responseContains("number: '10'
number_ltrim_zeros: '010'
number_ltrim_zeros_multiple:
  - '010'
  - '020'
  - '030'");

    // Enable trimming of leading zeros.
    $this->config('webform.settings')
      ->set('number.ltrim_zeros', TRUE)
      ->save();

    // Check that leading zeros are now trimmed.
    $this->postSubmission($webform);
    $assert_session->responseContains("number: '10'
number_ltrim_zeros: '10'
number_ltrim_zeros_multiple:
  - '10'
  - '20'
  - '30'");

  }

}
