<?php
namespace LoupeSearch;

use LoupeSearch\Form\ConfigForm;
use Laminas\ServiceManager\ServiceLocatorInterface;
use Laminas\View\Renderer\PhpRenderer;
use Laminas\Mvc\Controller\AbstractController;
use Laminas\EventManager\Event;
use Laminas\EventManager\SharedEventManagerInterface;
use Omeka\Module\AbstractModule;
use Omeka\Api\Representation\ItemRepresentation;
use Omeka\Logger;

class Module extends AbstractModule {

  protected $isSearching = false;

  public function setSearching($isSearching) {
    $this->isSearching = $isSearching;
  }

  public function getSearching() {
    return $this->$isSearching;
  }

  public function getConfig() {
    return include __DIR__ . '/config/module.config.php';
  }

  public function getConfigForm(PhpRenderer $renderer) {
    $services = $this->getServiceLocator();
    $settings = $services->get('Omeka\Settings');
    $form = new ConfigForm;
    $form->init();
    $form->setData([
      'loupesearch_allowed_apis' => $settings->get('loupesearch_allowed_apis'),
    ]);
    return $renderer->formCollection($form, false);
  }

  public function handleConfigForm(AbstractController $controller) {
    $services = $this->getServiceLocator();
    $settings = $services->get('Omeka\Settings');
    $form = new ConfigForm;
    $form->init();
    $form->setData($controller->params()->fromPost());
    if (!$form->isValid()) {
      $controller->messenger()->addErrors($form->getMessages());
      return false;
    }
    $formData = $form->getData();
    $settings->set('loupesearch_allowed_apis', $formData['loupesearch_allowed_apis']);
    return true;
  }

  public function attachListeners(SharedEventManagerInterface $sharedEventManager) {
    $sharedEventManager->attach('Omeka\Api\Adapter\ItemAdapter', 'api.search.query', [$this, 'hookApiSearchQuery']);
  }

  public function hookApiSearchQuery(Event $event) {

    $services = $this->getServiceLocator();
    $logger = $services->get('Omeka\Logger');
    // get the module settings
    $settings = $services->get('Omeka\Settings');
    // check if the current API is allowed
    $allowedAPIs = $settings->get('loupesearch_allowed_apis');
    $currentAPI = preg_match('/^\/api\/items[\?|\/].+$/', $_SERVER['REQUEST_URI']) ? 'REST' : 'PHP';
    if ((gettype($allowedAPIs) !== 'array') || !in_array($currentAPI, $allowedAPIs)) {
      //$logger->notice(sprintf('LoupeSearch: requesting the %s API is not allowed (%s)', $currentAPI, $_SERVER['REQUEST_URI']));
      return;
    }

    // get the item adapter
    $search = $event->getTarget();
    $request = $event->getParam('request');
    $queryBuilder = $event->getParam('queryBuilder');
    d($search, $request, $_SERVER['REQUEST_URI'], $_GET, $request->getContent(), serialize($request->getContent()), $request->getOperation(), $queryBuilder);
    //$logger->notice(sprintf('LoupeSearch: processed search (%s)', $_SERVER['REQUEST_URI']));
  }

  public function install(ServiceLocatorInterface $serviceLocator) {
    $settings = $serviceLocator->get('Omeka\Settings');
    $settings->set('loupesearch_allowed_apis', ['REST']);
  }

  public function upgrade($oldVersion, $newVersion, ServiceLocatorInterface $serviceLocator) {
    $settings = $serviceLocator->get('Omeka\Settings');
  }

  public function uninstall(ServiceLocatorInterface $serviceLocator) {
    $settings = $serviceLocator->get('Omeka\Settings');
    $settings->delete('loupesearch_allowed_apis');
  }
}
