<?php

class VoluntarioForm extends TPage
{
    protected $form;

    public function __construct()
    {
        parent::__construct();
        
        // Importante: define que esta página pode ser exibida em cortina
        parent::setTargetContainer('adianti_right_panel');

        $this->form = new BootstrapFormBuilder('form_Voluntario');
        $this->form->setFormTitle('Cadastro de Voluntário');

        $id      = new TEntry('id');
        $nome    = new TEntry('nome');
        $fone    = new TEntry('fone');
        $celular = new TEntry('celular');
        $cargo   = new TEntry('cargo');
        $atuacao = new TText('atuacao');

        $id->setEditable(FALSE);
        $id->setSize('50');
        $nome->addValidation('Nome', new TRequiredValidator);

        $this->form->addFields( [new TLabel('ID')], [$id] );
        $this->form->addFields( [new TLabel('Nome')], [$nome] );
        $this->form->addFields( [new TLabel('Telefone')], [$fone], [new TLabel('Celular')], [$celular] );
        $this->form->addFields( [new TLabel('Cargo')], [$cargo] );
        $this->form->addFields( [new TLabel('Atuação')], [$atuacao] );

        $this->form->addAction('Salvar', new TAction([$this, 'onSave']), 'fa:save white')->btnClass = 'btn btn-primary';
        $this->form->addActionLink('Fechar', new TAction([$this, 'onClose']), 'fa:times red');

        parent::add($this->form);
    }

    public function onSave($param)
    {
        try {
            TTransaction::open('permission');
            $this->form->validate();
            
            $object = new Voluntario;
            $object->fromArray($param);
            $object->store();
            
            TTransaction::close();
            new TMessage('info', 'Registro salvo com sucesso');
            
            // Recarrega a listagem que está por baixo da cortina
            TApplication::loadPage('VoluntarioList', 'onReload');
        } catch (Exception $e) {
            new TMessage('error', $e->getMessage());
        }
    }

    public static function onClose($param)
    {
       // TSidePage::close();
       TScript::create("Template.closeRightPanel()");
    }
    
    public function onEdit($param)
    {
        try {
            if (isset($param['key'])) {
                TTransaction::open('permission');
                $object = new Voluntario($param['key']);
                $this->form->setData($object);
                TTransaction::close();
            }
        } catch (Exception $e) {
            new TMessage('error', $e->getMessage());
        }
    }
}