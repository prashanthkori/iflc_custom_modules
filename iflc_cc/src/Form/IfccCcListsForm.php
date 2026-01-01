<?php

namespace Drupal\iflc_cc\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Messenger\MessengerInterface;

class IfccCcListsForm extends FormBase
{
    protected $constantContactService;

    public function getFormId()
    {
        return 'iflc_cc_lists_form';
    }

    public function buildForm(array $form, FormStateInterface $form_state)
    {
        $config = \Drupal::config('iflc_cc.settings');
        $cc_lists = $config->get('cc_lists') ?: [];

        $form['load_list'] = ['#type' => 'submit'];

        if (!empty($cc_lists)) {
            $rows = [];
            foreach ($cc_lists as $id => $name) {
                $rows[] = [$name, $id];
            }
            $form['lists'] = [
                '#type' => 'table',
                '#header' => ['Name', 'ID'],
                '#rows' => $rows,
                '#empty' => $this->t('Your Constant Contact account does not have lists. Try reloading them.'),
            ];
            $form['load_list'] += [
                '#prefix' => $this->t('If you are not seeing your latest lists, reload them. '),
                '#value' => $this->t('Reload Constant Contact Lists'),
            ];
        } else {
            $form['lists'] = ['#markup' => '<p>' . $this->t('Lists have not been loaded yet.') . '</p>'];
            $form['load_list']['#value'] = $this->t('Load Constant Contact Lists');
        }

        return $form;
    }

    public function submitForm(array &$form, FormStateInterface $form_state)
    {
        // Ensure the service is available
        if (!$this->constantContactService) {
            \Drupal::messenger()->addMessage($this->t('Service is not available.'), MessengerInterface::TYPE_ERROR);
            return;
        }

        $cc = $this->constantContactService->cc_initialize();
        $token = $this->constantContactService->_cc_access_token();
        try {
            $lists = $cc->listService->getLists($token);
            if ($lists) {
                $cc_lists = [];
                foreach ($lists as $list) {
                    $cc_lists[$list->id] = $list->name;
                }
                asort($cc_lists);
                \Drupal::configFactory()->getEditable('iflc_cc.settings')->set('cc_lists', $cc_lists)->save();
                \Drupal::messenger()->addMessage($this->t('Lists are loaded successfully.'));
            } else {
                \Drupal::messenger()->addMessage($this->t('There was a problem loading your lists.'), MessengerInterface::TYPE_ERROR);
            }
        } catch (\Exception $e) {
            \Drupal::messenger()->addMessage($this->t('Error: @message', ['@message' => $e->getMessage()]), MessengerInterface::TYPE_ERROR);
        }
    }
}

