<?php
namespace LoupeSearch\Form;

use Laminas\Form\Form;
use Laminas\Validator\Callback;

class ConfigForm extends Form {
  public function init() {

    $this->add([
      'type' => 'multicheckbox',
      'name' => 'loupesearch_allowed_apis',
      'options' => [
        'label' => 'Allowed APIs', // @translate
        'info' => 'Only requests sent through these APIs will be processed. Leave unchecked to disable the processing.', // @translate
        'use_hidden_element' => true,
        'checked_value' => 'yes',
        'unchecked_value' => 'no',
        'value_options' => [
          'REST' => 'REST API',
          'PHP' => 'PHP API',
        ],
      ],
      'attributes' => [
        'id' => 'loupesearch-allowed-apis',
      ],
    ]);

  }
}
