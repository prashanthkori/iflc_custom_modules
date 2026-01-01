<?php

namespace Drupal\iflc_magazine\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\file\Entity\File;

class IflcMagazineForm extends ConfigFormBase
{
    /**
     * {@inheritdoc}
     */
    protected function getEditableConfigNames()
    {
        return ['iflc_magazine.settings'];
    }

    /**
     * {@inheritdoc}
     */
    public function getFormId()
    {
        return 'iflc_magazine_admin';
    }

    /**
     * Custom form builder (alias for buildForm)
     */
    public function iflc_magazine_admin(array $form, FormStateInterface $form_state)
    {
        return $this->buildForm($form, $form_state);
    }

    public function buildForm(array $form, FormStateInterface $form_state)
    {
        $config = $this->config('iflc_magazine.settings');

        // Text field for Issuu link
        $form['iflc_magazine_link'] = [
            '#type' => 'textfield',
            '#title' => $this->t('Issuu Link'),
            '#default_value' => $config->get('iflc_magazine_link') ?? '',
            '#description' => $this->t('The direct link to the magazine on Issuu'),
            '#required' => TRUE,
        ];

        // File upload for magazine cover
        $form['iflc_magazine_cover'] = [
            '#type' => 'managed_file',
            '#title' => $this->t('Magazine Cover'),
            '#default_value' => $config->get('iflc_magazine_cover') ? [$config->get('iflc_magazine_cover')] : [],
            '#description' => $this->t('Set the cover image to be seen on the front page'),
            '#upload_location' => 'public://magazine-cover/',
            '#upload_validators' => [
                'file_validate_extensions' => ['jpg', 'jpeg', 'png', 'gif'],
            ],
            '#multiple' => FALSE,
        ];

        return parent::buildForm($form, $form_state);
    }

    /**
     * Custom submit handler (alias for submitForm)
     */
    public function iflc_magazine_form_submit(array &$form, FormStateInterface $form_state)
    {
        $this->submitForm($form, $form_state);
    }

    public function submitForm(array &$form, FormStateInterface $form_state)
    {
        $config = $this->configFactory()->getEditable('iflc_magazine.settings');
        $config->set('iflc_magazine_link', $form_state->getValue('iflc_magazine_link'));

        $file_id = $form_state->getValue('iflc_magazine_cover')[0] ?? NULL;

        if ($file_id) {
            $file = File::load($file_id);
            if ($file) {
                // Set new file as permanent
                $file->setPermanent();
                $file->save();

                // Remove old file if exists
                $old_file_id = $config->get('iflc_magazine_cover');
                if ($old_file_id && $old_file_id != $file_id) {
                    $old_file = File::load($old_file_id);
                    if ($old_file) {
                        $old_file->delete();
                    }
                }

                // Store new file ID
                $config->set('iflc_magazine_cover', $file_id);
            }
        }

        $config->save();

        parent::submitForm($form, $form_state);
    }
}

