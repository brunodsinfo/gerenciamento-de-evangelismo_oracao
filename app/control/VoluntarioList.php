<?php

class VoluntarioList extends TPage
{
    private $form;
    private $datagrid;
    private $pageNavigation;
    private $databasename = 'permission'; // <--- Altere para o nome do seu .ini
    private $activeRecord = 'Voluntario';

    public function __construct()
    {
        parent::__construct();

        // 1. Formulário de Busca
        $this->form = new BootstrapFormBuilder('form_search_Voluntario');
        $this->form->setFormTitle('Consultar Voluntários');

        $nome = new TEntry('nome');
        $this->form->addFields( [new TLabel('Nome')], [$nome] );
        
        // Botão Buscar
        $this->form->addAction('Buscar', new TAction([$this, 'onSearch']), 'fa:search blue');
        
        // Botão Novo (Abre na cortina lateral)
       // $btn_novo = $this->form->addActionLink('Novo', new TAction(['VoluntarioForm', 'onEdit']), 'fa:plus green');
       // $btn_novo->setParameter('target_container', 'adianti_right_panel');

        // 1. Cria a ação primeiro
        $action_novo = new TAction(['VoluntarioForm', 'onEdit']);

        // 2. Define o alvo da ação para a cortina lateral (right panel)
        $action_novo->setParameter('target_container', 'adianti_right_panel');

        // 3. Adiciona o link ao formulário passando a ação já configurada
        $this->form->addActionLink('Novo', $action_novo, 'fa:plus green');

        // 2. Criação da Datagrid
        $this->datagrid = new BootstrapDatagridWrapper(new TDataGrid);
        $this->datagrid->style = 'width: 100%';

        $this->datagrid->addColumn(new TDataGridColumn('id', 'ID', 'center', '50'));
        $this->datagrid->addColumn(new TDataGridColumn('nome', 'Nome', 'left'));
        $this->datagrid->addColumn(new TDataGridColumn('celular', 'Celular', 'left'));
        $this->datagrid->addColumn(new TDataGridColumn('cargo', 'Cargo', 'left'));

        // Ação Editar (Cortina Lateral)
        $action_edit = new TDataGridAction(['VoluntarioForm', 'onEdit']);
        $action_edit->setButtonClass('btn btn-default');
        $action_edit->setImage('far:edit blue');
        $action_edit->setField('id');
        $action_edit->setParameter('target_container', 'adianti_right_panel');
        $this->datagrid->addAction($action_edit);

        // Ação Excluir
        $action_del = new TDataGridAction([$this, 'onDelete']);
        $action_del->setButtonClass('btn btn-default');
        $action_del->setImage('far:trash-alt red');
        $action_del->setField('id');
        $this->datagrid->addAction($action_del);

        $this->datagrid->createModel();

        // 3. Paginação
        $this->pageNavigation = new TPageNavigation;
        $this->pageNavigation->setAction(new TAction([$this, 'onReload']));

        // Montagem da página
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->add($this->form);
        $container->add(TPanelGroup::pack('', $this->datagrid, $this->pageNavigation));
        
        parent::add($container);
    }

    /**
     * Método obrigatório para carregar/recarregar a listagem
     */
    public function onReload($param = NULL)
    {
        try {
            TTransaction::open($this->databasename);
            $repository = new TRepository($this->activeRecord);
            
            $criteria = new TCriteria;
            $filterVars = TSession::getValue(__CLASS__ . '_filter_data');
            if (isset($filterVars['nome']) && $filterVars['nome']) {
                $criteria->add(new TFilter('nome', 'like', "%{$filterVars['nome']}%"));
            }

            $criteria->setProperty('order', 'id');
            $criteria->setProperty('direction', 'desc');
            $criteria->setProperty('limit', 10);
            $criteria->setProperties($param); 

            $objects = $repository->load($criteria);
            $this->datagrid->clear();
            if ($objects) {
                foreach ($objects as $object) {
                    $this->datagrid->addItem($object);
                }
            }

            $criteria->resetProperties();
            $count = $repository->count($criteria);
            $this->pageNavigation->setCount($count);
            $this->pageNavigation->setProperties($param);

            TTransaction::close();
        } catch (Exception $e) {
            new TMessage('error', $e->getMessage());
        }
    }

    /**
     * Método disparado pelo botão buscar
     */
    public function onSearch()
    {
        $data = $this->form->getData();
        TSession::setValue(__CLASS__ . '_filter_data', (array) $data);
        $this->onReload(['offset' => 0, 'first_page' => 1]);
    }

    /**
     * Excluir registro
     */
    public function onDelete($param)
    {
        $action = new TAction([$this, 'Delete']);
        $action->setParameters($param);
        new TQuestion('Deseja realmente excluir?', $action);
    }

    public function Delete($param)
    {
        try {
            TTransaction::open($this->databasename);
            $object = new Voluntario($param['id']);
            $object->delete();
            TTransaction::close();
            $this->onReload();
        } catch (Exception $e) {
            new TMessage('error', $e->getMessage());
        }
    }

    /**
     * Exibe a página ao carregar
     */
    public function show()
    {
        if (!$this->loaded) {
            $this->onReload();
        }
        parent::show();
    }
}