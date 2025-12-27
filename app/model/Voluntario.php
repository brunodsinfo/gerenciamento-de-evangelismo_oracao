<?php

class Voluntario extends TRecord
{
    const TABLENAME  = 'tb_voluntario';
    const PRIMARYKEY = 'id';
    const IDPOLICY   = 'max'; // {max, serial}

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        
        // Mapeamento dos atributos (opcional no Adianti, mas boa prática para clareza)
        parent::addAttribute('nome');
        parent::addAttribute('fone');
        parent::addAttribute('celular');
        parent::addAttribute('cargo');
        parent::addAttribute('atuacao');
    }
}