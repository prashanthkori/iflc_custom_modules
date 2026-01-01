<?php

namespace Drupal\iflc_cc\Service;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Ctct\ConstantContact;
use Ctct\Components\Contacts\Contact;
use Ctct\Components\Contacts\ContactList;
use Ctct\Components\Contacts\Note;
use Exception;


/**
 * Provides a service for Constant Contact API.
 */
class ConstantContactService
{

    protected $configFactory;
    protected $logger;
    protected $cc;

    /**
     * Constructs a new ConstantContactService.
     */
    public function __construct(ConfigFactoryInterface $configFactory, LoggerChannelFactoryInterface $loggerFactory)
    {
        $this->configFactory = $configFactory;
        $this->logger = $loggerFactory->get('iflc_cc');

        // Initialize ConstantContact API with API Key
        $api_key = $this->configFactory->get('iflc_cc.settings')->get('cc_api_key');
        if ($api_key) {
            $this->cc = new ConstantContact($api_key);
        } else {
            $this->logger->error('API Key is not set.');
        }
    }

    /**
     * Helper function to grab the access token.
     */
    public function _cc_access_token()
    {
        $access_token = $this->configFactory->get('iflc_cc.settings')->get('cc_access_token');
        if ($access_token) {
            return $access_token;
        } else {
            $this->logger->error('Access Token is not set.');
            return FALSE;
        }
    }

    /**
     * Helper function to initialize the CC API wrapper.
     */
    function _cc_initialize()
    {
        $cc = &drupal_static(__FUNCTION__);

        if (!isset($cc)) {
            $config = \Drupal::config('cc.settings');
            $api_key = $config->get('api_key');
            if ($api_key) {
                $cc = new ConstantContact($api_key);
            } else {
                _iflc_notify_error('iflc_cc', 'API Key is not set.', NULL);
            }
        }

        return $cc;
    }

    /**
     * Helper function to create ContactList.
     */
    public function _cc_instantiate_list($params)
    {
        return ContactList::create($params);
    }

    /**
     * Helper function to create a Contact.
     */
    public function _cc_instantiate_contact($params)
    {
        return Contact::create($params);
    }

    /**
     * Helper function to create a Note.
     */
    public function _cc_instantiate_note($params)
    {
        return Note::create($params);
    }

    /**
     * Helper function to get ContactList by ID.
     */
    public function _cc_get_list($list_id)
    {
        try {
            $token = $this->_cc_access_token();
            if ($token) {
                return $this->cc->listService->getList($token, $list_id);
            }
        } catch (Exception $e) {
            $this->logger->error('Error fetching contact list: @message', ['@message' => $e->getMessage()]);
        }
        return FALSE;
    }

    /**
     * Helper function to get a contact by email.
     */
    public function _cc_get_contact($email)
    {
        try {
            $token = $this->_cc_access_token();
            if ($token) {
                return $this->cc->contactService->getContacts($token, ['email' => $email])->results;
            }
        } catch (Exception $e) {
            $this->logger->error('Error fetching contact: @message', ['@message' => $e->getMessage()]);
        }
        return FALSE;
    }

    /**
     * Helper function to add a new contact.
     */
    public function _cc_create_contact($contact, $params = [])
    {
        try {
            $token = $this->_cc_access_token();
            if ($token) {
                return $this->cc->contactService->addContact($token, $contact, $params);
            }
        } catch (Exception $e) {
            $this->logger->error('Error adding contact: @message', ['@message' => $e->getMessage()]);
        }
        return FALSE;
    }

    /**
     * Wrapper to the ConstantContact updateContact method.
     */
    public function _cc_update_contact($contact, $params)
    {
        try {
            $token = $this->_cc_access_token();
            if ($token) {
                return $this->cc->contactService->updateContact($token, $contact, $params);
            }
        } catch (Exception $e) {
            $this->logger->error('Error updating contact: @message', ['@message' => $e->getMessage()]);
        }
        return FALSE;
    }

    /**
     * Validation callback for iflc_cc_lists_form.
     */
    public function iflc_cc_lists_form_validate($form, &$form_state)
    {
        if (!$this->_cc_initialize()) {
            $form_state->setErrorByName('load_list', t('Cannot instantiate ConstantContact'));
        }
    }
}

