<?php
namespace Fluent;

class Event
{
    protected $_defaults = array();

    public function __construct($defaults)
    {
        $this->_defaults = $defaults;
    }

    /**
     * @param int $id
     * @return \Fluent\Event\Get
     */
    public function get($id)
    {
        return new Event\Get(
            new Api($this->_defaults['key'], $this->_defaults['secret'], $this->_defaults['endpoint'] ?? null),
            $id
        );
    } 

    /**
     * @return \Fluent\Event\Find
     */
    public function find()
    {
        return new Event\Find(
            new Api($this->_defaults['key'], $this->_defaults['secret'], $this->_defaults['endpoint'] ?? null)
        );
    } 
}
