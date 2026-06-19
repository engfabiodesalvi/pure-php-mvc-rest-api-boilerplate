<?php
class UserController extends BaseController
{
        public function listAction()
        {
            // Definindo  tipo de dado das variáveis que estão dentro das estruturas de decisão
            $erroDescription = '';
            $responseData = '';
            $errorHeader = '';

            $requestMethod = $_SERVER["REQUEST_METHOD"];
            $stringParamsArray = $this->getStringParams();

            // print_r($requestMethod);
            // exit;

            if (strtoupper($requestMethod) == 'GET') {
                try {
                    $userModel = new UserModel();

                    $intLimit = 10;
                    if (isset($stringParamsArray['limit']) && $stringParamsArray['limit']) {
                        $intLimit = $stringParamsArray['limit'];
                    }

                    $usersArray = $userModel->getUsers($intLimit);
                    $responseData = json_encode($usersArray);
                } catch (Error $e) {
                    $erroDescriptin = $e->getMessage().'Something went wrong! Please contact technical support!';
                    $errorHeader = 'HTTP/1.1 500 Internal Server Error';
                }
            } else {
                $erroDescription = 'Method not supported';
                $errorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            }

            // send output
            if (!$erroDescription) {
                $this->sendOutput(
                    $responseData,
                    array('Content-Type: application/json', 'HTTP/1.1 200 OK')
                );
            } else {
                $this->sendOutput(
                    json_encode(
                        array(
                            'error' => $erroDescription,                            
                        )
                    ),
                    array(
                        'Content-Type: application/json',
                        $errorHeader
                    )
                );
            }
        }

        public function storageAction()
        {
            // Definindo  tipo de dado das variáveis que estão dentro das estruturas de decisão
            $erroDescription = '';
            $responseData = '';
            $errorHeader = '';

            $requestMethod = $_SERVER["REQUEST_METHOD"];
            $bodyContent =  $this->getBodyContent();
                            
     

            // echo json_encode($responseData);
            
            // Verifica se o método da requisição é POST
            if (strtoupper($requestMethod) == 'POST') {
                try {
                    $userModel = new UserModel();

                    $responseData = $userModel->storageUser($bodyContent);

                    // echo json_encode($responseData);

                    //$responseData = json_encode($usersArray);
                } catch (Error $e) {
                    $erroDescriptin = $e->getMessage().'Something went wrong! Please contact technical support!';
                    $errorHeader = 'HTTP/1.1 500 Internal Server Error';
                }                
            } else {
                $erroDescription = 'Method not supported';
                $errorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            }

            // send output
            if (!$erroDescription) {
                $this->sendOutput(
                    is_string($responseData) ?
                         $responseData :
                         json_encode(
                            $responseData,
                            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
                            ),
                    array('Content-Type: application/json', 'HTTP/1.1 207 Multi-Status')
                );
            } else {
                $this->sendOutput(
                    json_encode(
                        array(
                            'error' => $erroDescription,                            
                        )
                    ),
                    array(
                        'Content-Type: application/json',
                        $errorHeader
                    )
                );
            }            
           
        }
}