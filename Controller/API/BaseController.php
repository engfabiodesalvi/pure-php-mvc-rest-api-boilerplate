<?php
class BaseController
{

    // Enviar uma mensagem padrão quando houver uma chamada a um método não implementado
    public function __call($name, $arguments)
    {
        
        $this->sendOutput('', array('HTTP/1.1 404 Not Found'));
        //throw new \Exception('Not implemented');
    }

    // Obter as query string params
    protected function getStringParams() : array
    {
        parse_str($_SERVER['QUERY_STRING'], $query);
        return $query;
    }

    // Função padrão para formatar o envio de mensagem
    protected function sendOutput(mixed $data, $httpHeaders=array())
    {
        header_remove('Set-Cookie');

        if (is_array($httpHeaders) && count($httpHeaders)) {
            foreach ($httpHeaders as $httpHeader) {
                header($httpHeader);
            }
        }

        echo $data;
    }
}