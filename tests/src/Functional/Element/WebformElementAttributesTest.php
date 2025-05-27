<?php

namespace Drupal\Tests\webform\Functional\Element;

use Drupal\Tests\user\Traits\UserCreationTrait;

/**
 * Tests for webform element attributes.
 *
 * @group webform
 */
class WebformElementAttributesTest extends WebformElementBrowserTestBase {

  use UserCreationTrait;

  /**
   * Webforms to load.
   *
   * @var array
   */
  protected static $testWebforms = ['test_element_attributes'];

  /**
   * Tests element attributes.
   */
  public function testAttributes() {
    $assert_session = $this->assertSession();

    /* Rendering */

    $this->drupalGet('/webform/test_element_attributes');

    // Check four and five are merged in class select other text field.
    $assert_session->fieldValueEquals('webform_element_attributes[class][other]', 'four five');

    // Check one, two, four, and five are merged in class text field.
    $assert_session->fieldValueEquals('webform_element_attributes_no_classes[class]', 'one two four five');

    /* Submit */

    // Check default value handling.
    $this->drupalGet('/webform/test_element_attributes');
    $this->submitForm([], 'Submit');
    $assert_session->responseContains("webform_element_attributes:
  class:
    - one
    - two
    - four
    - five
  style: 'color: red'
  custom: test
webform_element_attributes_no_classes:
  class:
    - one
    - two
    - four
    - five");
  }

  /**
   * Test error message if the attributes YAML string is invalid.
   *
   * @param string $main_property
   *   Name of the main property which has a YAML attributes input.
   * @param string $element_title
   *   Human label of the main property.
   *
   * @dataProvider providerTestInvalidYaml
   */
  public function testInvalidElementAttributesValidation(
    string $main_property,
    string $element_title,
  ): void {
    $moduleInstaller = \Drupal::service('module_installer');
    $moduleInstaller->install(['webform_ui']);
    $adminAccount = $this->createUser(['administer webform']);
    $this->drupalLogin($adminAccount);
    $this->drupalGet('admin/structure/webform/manage/contact/element/message/edit');
    $this->assertSession()->statusCodeEquals(200);

    $this->assertSession()->pageTextContains("$element_title custom attributes (YAML)");

    $this->submitForm(
      [
        "properties[$main_property][attributes]" => 'invalid: YAML: string',
      ],
      'Save',
    );

    // We shouldn't get any exception, but instead we should see the actual
    // validation error message.
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->elementTextContains('css', '[role="alert"]', 'Error message');
    /** @see \Drupal\webform\Element\WebformElementAttributes::processWebformElementAttributes() */
    $this->assertSession()->pageTextContains("$element_title custom attributes (YAML) is not valid.");
  }

  /**
   * Data provider for ::testInvalidElementAttributesValidation().
   *
   * @return array[]
   *   The test cases.
   */
  public static function providerTestInvalidYaml(): array {
    return [
      'attributes' => ['attributes', 'Element'],
      'wrapper_attributes' => ['wrapper_attributes', 'Wrapper'],
    ];
  }

}
