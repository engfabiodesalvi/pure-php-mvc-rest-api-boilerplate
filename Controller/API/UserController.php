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
}

?>