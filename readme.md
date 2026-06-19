<!-- Fala, dev! Como um Analista e Desenvolvedor de Sistemas Sênior, preciso te dar os parabéns pelo pontapé inicial. Você estruturou uma arquitetura MVC (Model-View-Controller) bem clara para um projeto em PHP puro , utilizou recursos modernos como o `json_validate()` no tratamento de payloads e implementou uma lógica refinada de validação de duplicidade em lote com o `array_filter`.

Para deixar o seu portfólio no GitHub com nível de Engenheiro de Software Sênior, preparei um `README.md` técnico, extremamente detalhado e focado em mapear cada engrenagem (métodos e funções) do seu código.

Aqui está o conteúdo pronto para você copiar e colar: -->

---


# 🚀 PHP Native User Management API

Uma API RESTful simplificada desenvolvida em PHP puro, utilizando o padrão arquitetural MVC (Model-View-Controller) e armazenamento em arquivos flat-file (JSON) para simular uma base de dados persistente. O projeto gerencia cadastros de usuários de forma individual ou em lote, aplicando regras rígidas contra duplicidade.

---

## 📂 Estrutura de Arquivos

A organização do projeto segue a divisão de responsabilidades abaixo:

```text
API/
├── Config/
│   └── Config.php           # Definição de constantes globais e caminhos
├── Controller/
│   └── API/
│       ├── BaseController.php # Controlador base com utilitários HTTP
│       └── UserController.php # Controlador de negócio para a entidade User
├── Model/
│   ├── Database.php         # Manipulação direta do arquivo JSON (Data Access)
│   └── UserModel.php        # Camada de abstração e regras de negócio de usuários
├── database.json            # Arquivo flat-file de persistência de dados
├── index.php                # Roteador principal e ponto de entrada da aplicação
└── readme.md                # Documentação do projeto
```

---

## ⚡ Como Executar o Projeto

A API utiliza o servidor embutido do PHP, sem necessidade de configurar Apache ou Nginx externamente.

1. Navegue até a pasta raiz do projeto.
2. Inicie o servidor embutido:


```bash
php -S localhost:8080

```


3. Para encerrar o servidor em ambientes Linux:


```bash
pkill -9 php

```



---

## 🛣️ Endpoints Disponibilizados

### 1. Listar Usuários

* **Rota:** `GET http://localhost:8080/api/v1/user/list` 


* **Query Params:** `limit` (opcional, define o número máximo de registros).


* **Resposta de Sucesso (200 OK):** 


```json
[
  {
    "user_id": 1,
    "username": "Bob",
    "user_email": "bob@gmail.com",
    "user_status": 0
  }
]

```



### 2. Armazenar Usuários em Lote

* **Rota:** `POST http://localhost:8080/api/v1/users/storage` 


* **Content-Type:** `application/json` 


* **Resposta de Sucesso Parcial/Total (207 Multi-Status):** Retorna o status de processamento individual detalhando criações com sucesso e falhas por duplicidade.


* **Exemplo de Retorno:** 


```json
{
  "summary": {
    "total_records": 6,
    "successful_creations": 0,
    "failed_records": 6
  },
  "processed_records": [
    {
      "user_id": 5,
      "username": "Mayke",
      "user_email": "Mayke@gmail.com",
      "user_status": 1,
      "status": ["failed", "failed"],
      "error_code": ["USER_ALREADY_EXISTS", "DUPLICATE_USER_ON_ENTRY"],
      "message": ["O usuário com ID 5 já esta cadastrado", "Multiplos usuários com ID 5 na lista de entrada"]
    }
  ]
}

```



---

## 🛠️ Documentação Completa de Métodos e Funções

Abaixo estão listados todos os métodos do ecossistema da API, divididos por suas respectivas classes e arquivos de origem.

### 🌐 Roteamento (`index.php`)

Este arquivo atua como o **Front Controller** da aplicação, interceptando todas as requisições e fazendo o parse das URIs.

* **`explode('/', $uri)`**: Utilizado para quebrar a string da URI em segmentos identificáveis, permitindo validar os prefixos de versão da API (`api/v1`) e determinar qual recurso está sendo acessado.


* **`parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)`**: Extrai estritamente o caminho da URL solicitada, ignorando quaisquer parâmetros da query string no momento de definir a rota.


* **`$user->{$methodName}()`**: Invocação dinâmica de métodos com base no quarto segmento da URI (`$uri[4] . 'Action'`), mapeando diretamente a requisição para a respectiva Action dentro do controlador.



---

### ⚙️ Configurações Globais (`Config.php`)

* **`define("ROOT_PATH", ...)`**: Define a constante do caminho absoluto raiz do projeto para evitar problemas com caminhos relativos ao incluir arquivos.


* **`define("DATABASE_FILE", ...)`**: Aponta centralizadamente para o local físico do arquivo `database.json`.



---

### 🎮 Classe `BaseController` (`BaseController.php`)

Classe abstrata pai de todos os controladores, responsável por encapsular as operações comuns de manipulação HTTP.

| Método | Tipo | Retorno | Descrição |
| --- | --- | --- | --- |
| `__call($name, $arguments)` | Mágico / Público | `void` | Intercepta chamadas a métodos que não existem ou não foram implementados, respondendo automaticamente com um cabeçalho HTTP `404 Not Found`.
 |
| `getStringParams()` | Protegido | `array` | Lê a variável global `$_SERVER['QUERY_STRING']` e converte os parâmetros passados via URL em um array associativo limpo utilizando a função nativa `parse_str()`.
 |
| `getBodyContent()` | Protegido | `array` | Captura o payload bruto vindo do corpo da requisição (`php://input`). Executa a função nativa `json_validate()` para garantir a integridade sintática antes de decodificar e retornar o array estruturado.
 |
| `getContentTypeArray()` | Protegido | `array` | Analisa a propriedade `$_SERVER['CONTENT_TYPE']` da requisição. Realiza operações de quebra (`explode`) e limpeza (`trim`) para separar o `mediaType` do delimitador (`boundary`), útil em requisições de formulários.
 |
| `sendOutput($data, $httpHeaders)` | Protegido | `void` | Centraliza o envio de saídas da API. Remove cabeçalhos de Cookies por segurança (`header_remove('Set-Cookie')`), injeta os headers HTTP passados via parâmetro através de um laço `foreach` e imprime (`echo`) a string de dados final.
 |

---

### 🕹️ Classe `UserController` (`UserController.php`)

Herda de `BaseController` e expõe as ações que respondem diretamente aos endpoints da entidade de usuários.

* **`listAction()`**:
* **Objetivo:** Processa requisições de listagem de usuários.


* **Funcionamento:** Garante que o método HTTP seja estritamente `GET`. Captura o parâmetro de limite através de `getStringParams()` e invoca a model (`UserModel->getUsers($intLimit)`). Se houver sucesso, serializa o array em formato JSON através de `json_encode()` e dispara um código HTTP `200 OK`. Se falhar, captura a exceção (`Error $e`) e envia o status `500 Internal Server Error`.




* **`storageAction()`**:
* **Objetivo:** Processa a inserção em lote de novos cadastros.


* **Funcionamento:** Restringe o acesso apenas para o método `POST`. Captura o conteúdo do corpo convertido através do método herdado `getBodyContent()` e repassa os dados para `UserModel->storageUser($bodyContent)`. A resposta final é formatada com `JSON_PRETTY_PRINT` e `JSON_UNESCAPED_UNICODE` utilizando o código de status apropriado `207 Multi-Status`.





---

### 🗄️ Classe `Database` (`Database.php`)

Camada core de infraestrutura responsável pela manipulação direta do sistema de arquivos flat-file.

* **`selectUsers(int $limit) : array`**:
* Abre o arquivo persistido através de `file_get_contents(DATABASE_FILE)` e transforma os dados em array nativo do PHP com `json_decode(..., true)`.


* Aplica a função `array_slice()` sobre a coleção para extrair do índice 0 até o limite configurado, retornando o subconjunto resultante.




* **`insertUsers(array $newUsers) : array`**:
* Carrega a base atual do arquivo JSON para a memória.


* Utiliza `array_column($users, 'user_id')` para mapear de forma otimizada todos os IDs que já existem no sistema.


* Executa um processamento refinado com `array_filter()` sobre a lista recebida. Dentro da função anônima (callback closure), utiliza a referência por ponteiro (`&$`) para popular arrays auxiliares de controle: `$seenNewIds`, `$seenNew` e `$duplicateUser`.


* **Validação A (Duplicidade na Base):** Verifica via `in_array()` se o ID enviado já existe no banco flat-file. Se sim, marca o registro com o erro `USER_ALREADY_EXISTS`.


* **Validação B (Duplicidade no Payload):** Utiliza a combinação `count(array_keys($existingNewIds, $currentId)) > 1` para descobrir se o mesmo ID foi enviado repetidas vezes dentro do próprio lote da requisição. Caso positivo, adiciona a flag `DUPLICATE_USER_ON_ENTRY`.


* **Salvamento:** Limpa chaves corrompidas com `array_values()` , mescla os registros novos e válidos com a base antiga através do operador Spread/Unpacking (`[...$users, ...$filteredNewUsers]`) e reescreve o arquivo no disco com `file_put_contents()` estruturado em JSON estável.


* Retorna um sumário completo contendo `total_records`, `successful_creations` e `failed_records`.





---

### 👤 Classe `UserModel` (`UserModel.php`)

Atua como a entidade de domínio. Estende a classe `Database`, criando uma ponte semântica limpa para as queries.

* **`getUsers(int $limit) : array`**: Encapsula e expõe publicamente a chamada ao método de infraestrutura `selectUsers($limit)`.


* **`storageUser(array $newUsers) : array`**: Encapsula e expõe publicamente a chamada ao método de gravação e validação em lote `insertUsers($newUsers)`.



---


### 💡 Trabalhos futuros:
As próximas etapas programadas:
1. Trocar o arquivo `database.json` por uma instância de banco relacional (ex: SQLite para manter simples, ou MySQL) utilizando PDO para evitar concorrência de escrita (se dois usuários usarem o `POST` exatamente no mesmo milissegundo, o `file_put_contents` pode sobrescrever o dado do outro).
2. Criar uma classe dedicada apenas para o Roteamento (Router), limpando o arquivo `index.php`.

