<?php

namespace Drupal\iflc_soundcloud\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\ReplaceCommand;

/**
 * Defines a form for configuring SoundCloud settings.
 */
class SoundCloudSettingsForm extends ConfigFormBase
{

    /**
     * {@inheritdoc}
     */
    protected function getEditableConfigNames()
    {
        return ['iflc_soundcloud.settings'];
    }

    /**
     * {@inheritdoc}
     */
    public function getFormId()
    {
        return 'soundcloud_settings_form';
    }

    /**
     * {@inheritdoc}
     */
    public function buildForm(array $form, FormStateInterface $form_state)
    {
        $config = $this->config('iflc_soundcloud.settings');

        $form['soundcloud_client_id'] = [
            '#type' => 'textfield',
            '#title' => $this->t('Client ID'),
            '#required' => TRUE,
            '#default_value' => $config->get('soundcloud_client_id') ?: '',
        ];

        $form['soundcloud_client_secret'] = [
            '#type' => 'textfield',
            '#title' => $this->t('Client Secret'),
            '#required' => TRUE,
            '#default_value' => $config->get('soundcloud_client_secret') ?: '',
        ];

        $form['access_token'] = [
            '#type' => 'fieldset',
            '#title' => $this->t('SoundCloud Access Token'),
            '#collapsible' => FALSE,
            '#collapsed' => FALSE,
            '#weight' => 25,
        ];

        $mode = $config->get('soundcloud_mode') ?: 'production';
        $access_token = $config->get('soundcloud_access_token_' . $mode);

        if (!$access_token) {
            soundcloud_request_token();
            $config = $this->config('iflc_soundcloud.settings');
            $access_token = $config->get('soundcloud_access_token_' . $mode);
        }

        $form['access_token']['info'] = _access_token_info($access_token, $mode);

        $form['access_token']['refresh'] = [
            '#type' => 'submit',
            '#value' => $this->t('Refresh Token'),
            '#submit' => ['::refreshToken'],
            '#ajax' => [
                'callback' => '::ajaxRefreshToken',
                'wrapper' => 'access-token-info-wrapper',
            ],
        ];

        $msg = $form_state->get('soundcloud') ?: '';
        $form['access_token']['results'] = [
            '#prefix' => '<div id="test-results-wrapper">',
            '#markup' => $msg,
            '#suffix' => '</div>',
        ];

        $form['new_token'] = [
            '#type' => 'submit',
            '#value' => $this->t('Request New Token'),
            '#submit' => ['::requestNewToken'],
        ];

        return parent::buildForm($form, $form_state);
    }

    /**
     * {@inheritdoc}
     */
    public function submitForm(array &$form, FormStateInterface $form_state)
    {
        $config = $this->configFactory->getEditable('iflc_soundcloud.settings');

        $config
            ->set('soundcloud_client_id', $form_state->getValue('soundcloud_client_id'))
            ->set('soundcloud_client_secret', $form_state->getValue('soundcloud_client_secret'))
            ->save();

        parent::submitForm($form, $form_state);
    }

    /**
     * Submit callback for requesting new token.
     */
    public function requestNewToken(array &$form, FormStateInterface $form_state)
    {
        soundcloud_request_new_token_submit($form, $form_state);
    }

    /**
     * Submit callback for refreshing token.
     */
    public function refreshToken(array &$form, FormStateInterface $form_state)
    {
        _submit_soundcloud_refresh_token($form, $form_state);
    }

    /**
     * Ajax callback for refreshing tokens.
     */
    public function ajaxRefreshToken(array &$form, FormStateInterface $form_state)
    {
        return _ajax_form_soundcloud_refresh_token($form, $form_state);
    }
}
