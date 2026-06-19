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
        // print_r($_SERVER);
        // print_r($_SERVER['QUERY_STRING']);
        

        parse_str($_SERVER['QUERY_STRING'], $query);
        return $query;
    }

    // Obter as query string params
    protected function getBodyContent() : array
    {
        // print_r($_SERVER);
        // print_r($_POST);
        // print_r(file_get_contents('php://input'));  
        // echo file_get_contents('php://input') . "\n";  

        //  $contentTypeArry = explode("; ", $_SERVER['CONTENT_TYPE']);
        // print_r($contentType);
        $contentTypeArray = $this->getContentTypeArray();
        $bodyContent = [];
        
        // Obtem o conteúdo json de body-content e o atribui a uma variável
        if  ($contentTypeArray['mediaType'] === 'application/json') {
            
            $bodyContentRaw = file_get_contents('php://input');
            // $bodyContentRaw = str_replace("'", '"', $bodyContentRaw);
            // echo $bodyContentRaw ."\n";
            // $bodyContent = json_decode($bodyContentRaw, true);
            // echo $bodyContent ."\n";

            // Validate first without wasting memory on decoding
            if (json_validate($bodyContentRaw)) {
                $bodyContent = json_decode($bodyContentRaw, true);
                // Process your data safely here
            } else {
                // Handle invalid JSON payload gracefully
                http_response_code(400);
                echo json_encode(['error' => 'Invalid JSON structure provided']);
            }            

        }

        // exit;
                
        return $bodyContent;
    }    

    // Passa content-type para array
    protected function getContentTypeArray(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'];
        $contentTypeArray = explode(";", $contentType);

        $mediaType = trim(
                        isset($contentTypeArray[0]) ? 
                            $contentTypeArray[0] : 
                            ""
                    );
        $boundary = trim(
                        isset($contentTypeArray[1]) ? 
                            explode("=", $contentTypeArray[1])[1] :
                            ""
                    );       

        return [
                'mediaType' => $mediaType,
                'boundary' => $boundary
            ];

        // print_r($contentType);

        // // Regex que separa o tipo de mídia e captura o valor do boundary
        // $pattern = '/^([^;]+);\s*boundary=(?:"([^"]+)"|([^;\s]+))/';

        // if (preg_match($pattern, trim($contentType), $contentTypeArray)) {
        //     $mediaType = trim($contentTypeArray[1]); // multipart/form-data
        //     $boundary = !empty($contentTypeArray[2]) ? $contentTypeArray[2] : $contentTypeArray[3]; // X-INSOMNIA-BOUNDARY

        //     // echo "\nTipo: " . $mediaType . "\n";
        //     // echo "Boundary: " . $boundary . "\n";
        //     return [
        //             'mediaType' => $mediaType,
        //             'boundary' => $boundary
        //         ];

        // } else {
        //     // echo "Formato inválido.";
        //     return [];
        // }
        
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