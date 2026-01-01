<?php

namespace Drupal\iflc_cc\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

class IfccCcSettingsForm extends ConfigFormBase
{
    protected function getEditableConfigNames()
    {
        return ['iflc_cc.settings'];
    }

    public function getFormId()
    {
        return 'iflc_cc_settings_form';
    }

    public function buildForm(array $form, FormStateInterface $form_state)
    {
        $config = $this->config('iflc_cc.settings');
        $fields = [
            'cc_api_key' => $this->t('API Key'),
            'cc_access_token' => $this->t('Access Token'),
            'cc_admin_email' => $this->t('Administration Email'),
        ];

        foreach ($fields as $key => $label) {
            $form[$key] = [
                '#type' => 'textfield',
                '#title' => $label,
                '#default_value' => $config->get($key) ?: '',
                '#required' => TRUE,
            ];
        }

        $form['cc_admin_email']['#description'] = $this->t('This email address will be emailed when Constant Contact fails to subscribe a user.');
        return parent::buildForm($form, $form_state);
    }

    public function submitForm(array &$form, FormStateInterface $form_state)
    {
        $config = $this->configFactory->getEditable('iflc_cc.settings');
        $config->set('cc_api_key', $form_state->getValue('cc_api_key'))
            ->set('cc_access_token', $form_state->getValue('cc_access_token'))
            ->set('cc_admin_email', $form_state->getValue('cc_admin_email'))
            ->save();
        parent::submitForm($form, $form_state);
    }
}

