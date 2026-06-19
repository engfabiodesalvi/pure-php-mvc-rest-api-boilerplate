<?php
class Database
{

    public function selectUsers(int $limit) : array
    {
        try {
            $users = json_decode(
                file_get_contents(
                    DATABASE_FILE
                ),
                true
            );
            $users = array_slice(
                $users,
                0,
                $limit
            );
            return $users;
        } catch(Exception $e) {
            throw New Exception(
                $e->getMessage()
            );
        }
        return false;
        
    }

    public function insertUsers(array $newUsers) : array
    {
        try {
            $users = json_decode(
                file_get_contents(
                    DATABASE_FILE
                ),
                true
            );
                        
            // $jsonString = json_encode($newUsers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            // echo "insertUsers" . $jsonString . "\n";

            // foreach ($users as $indUser => $user) {
            //     // echo $indUser . "\n";
            //     foreach ($newUsers as $indNewUser => $newUser) {
            //         // echo $indNewUser . "\n";
            //         if ($user['id'] === $newUser['id']) {
            //             array_splice($newUsers, $indNewUser, 1);
            //             echo $indNewUser . "\n";
            //             // break;
            //         }
            //     }
            // }

            // 1. Filter out the duplicates from $newUsers (from our previous step)
            // $existingIds = array_column($users, 'user_id');
            // $filteredNewUsers = array_filter($newUsers, function($item) use ($existingIds) {
            //     return !in_array($item['user_id'], $existingIds);
            // });

            // 2. Concatenate the original array with the clean unique new items
            // $finalStorage = [...$users, ...$filteredNewUsers];


            



            // 1. Extract IDs from existing users
            $existingIds = array_column($users, 'user_id');
            $existingNewIds = array_column($newUsers, 'user_id');
            // 2. Track unique IDs inside the new batch to prevent internal duplicates
            $seenNewIds = [];

            $seenNew = [];
            $duplicateUser = [];
            
            
            $filteredNewUsers = array_filter($newUsers, function($item) use ($existingIds, &$existingNewIds, &$seenNewIds, &$seenNew, &$duplicateUser) {
                $currentId = $item['user_id'];

                $itemTemp = $item; 
                
                $failed = false;

                // Check A: Is it already in the database/existing array?
                if (in_array($currentId, $existingIds)) {
                    $itemTemp['status'][] = 'failed';
                    $itemTemp['error_code'][] = 'USER_ALREADY_EXISTS';
                    $itemTemp['message'][] = "O usuário com ID $currentId já esta cadastrado";
                    
                    $failed = true; // Duplicate found, remove it
                }

                // Check B: Is it a duplicate inside the incoming $newUsers batch itself?
                //  if (in_array($currentId, $seenNewIds)) {
                if (count(array_keys($existingNewIds, $currentId)) > 1) {
                    $itemTemp['status'][] = 'failed';
                    $itemTemp['error_code'][] = 'DUPLICATE_USER_ON_ENTRY';
                    $itemTemp['message'][] = "Multiplos usuários com ID $currentId na lista de entrada";                    
                    $failed = true; // Internal duplicate found, remove it
                }


                if ($failed == true) {
                    $duplicateUser[] = $itemTemp;
                    return false;
                }


                // If it passes both checks, log it as seen and keep it
                $seenNewIds[] = $currentId;
                $seenNew['status'] = "success";
                $seenNew['message'] = "Usuário criado com sucesso.";
                $seenNew[] = $itemTemp;
                return true;
            });

            // 3. Reset array keys safely
            $filteredNewUsers = array_values($filteredNewUsers);

            $jsonString = json_encode($filteredNewUsers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            // echo "newUserstUsers" . $jsonString . "\n";            

            // 4. Concatenate the original array with the clean unique new items
            $finalStorage = [...$users, ...$filteredNewUsers];


            $jsonString = json_encode($finalStorage, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            // echo "allUsers" . $jsonString . "\n";

            // 5.
            $allUsers = $finalStorage;
            
            $jsonString = json_encode($allUsers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            file_put_contents(
                DATABASE_FILE,
                $jsonString                
            );

            $responseData = [
                "summary" => [
                    "total_records" => count($newUsers),
                    "successful_creations" => count($seenNewIds),
                    "failed_records" => count($newUsers) - count($seenNewIds),
                ],
                "processed_records" => [
                    ...$seenNew, 
                    ...$duplicateUser
                ]
            ];

            return $responseData;

        } catch(Exception $e) {
            throw New Exception(
                $e->getMessage()
            );
        }
        return false;
        
    }

}