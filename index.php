<?php

class TravelDataAggregator 
{
    private const API_A_URL = 'https://jsonplaceholder.typicode.com/users';
    private const API_B_URL = 'https://rickandmortyapi.com/api/character';
    private const TIMEOUT = 10;  
    
    private array $errorLog = [];
    
    private function fetchApiData(string $url, string $apiName): ?array 
    {
        try { 
            $context = stream_context_create([
                'http' => [
                    'timeout' => self::TIMEOUT,
                    'method' => 'GET',
                    'header' => 'User-Agent: TravelDataAggregator/1.0'
                ]
            ]);
            
            $response = @file_get_contents($url, false, $context);
            
            if ($response === false) {
                throw new Exception("Failed to fetch data from $apiName");
            }
            
            $data = json_decode($response, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("Invalid JSON response from $apiName : " . json_last_error_msg());
            }
            
            $this->logInfo("Successfully fetched data from $apiName");
            return $data;
            
        } 
        
        catch (Exception $e) {
            $this->errorLog[] = [
                'timestamp' => date('Y-m-d H:i:s'),
                'api' => $apiName,
                'error' => $e->getMessage()
            ];
            
            $this->logInfo("Failed to fetch data from $apiName");
            return null;
        }

    }

    private function normalizeApiAData(array $data): array 
    {
        $normalized = [];
        
        foreach ($data as $user) {
            $normalized[] = [
                'id' => $user['id'] ?? 'N/A',
                'name' => $user['name'] ?? 'N/A',
                'type' => 'User',  
                'status' => 'Active',  
                'gender' => 'Unknown',  
                'location' => $this->formatLocation($user),  
                'contact' => $user['email'] ?? 'N/A',
                'company' => $user['company']['name'] ?? 'N/A',
                'image' => 'N/A',  
                'url' => 'N/A',  
                'origin' => 'Travel Guides'
            ];
        }
        
        return $normalized;
    }
    
    private function formatLocation(array $user): string 
    {
        if (!isset($user['address'])) {
            return 'N/A';
        }
        
        $address = $user['address'];
        $parts = array_filter([
            $address['street'] ?? '',
            $address['suite'] ?? '',
            $address['city'] ?? '',
            $address['zipcode'] ?? ''
        ]);
        
        return !empty($parts) ? implode(', ', $parts) : 'N/A';
    }

    private function normalizeApiBData(array $data): array 
    {
        $normalized = [];
        $characters = $data['results'] ?? $data;

        foreach ($characters as $character) {
            $normalized[] = [
                'id' => $character['id'] ?? 'N/A',
                'name' => $character['name'] ?? 'N/A',
                'type' => $character['species'] ?? 'Unknown',  
                'status' => $character['status'] ?? 'Unknown',
                'gender' => $character['gender'] ?? 'Unknown',
                'location' => $character['location']['name'] ?? 'N/A',
                'contact' => 'N/A',  
                'company' => $character['origin']['name'] ?? 'N/A',  
                'image' => $character['image'] ?? 'N/A',
                'url' => $character['url'] ?? 'N/A',
                'origin' => 'Adventure Tourists'
            ];
        }
        
        return $normalized;
    }
        
    public function aggregateData(): array 
    {
        $combinedData = [];
        
        $apiAData = $this->fetchApiData(self::API_A_URL, 'Travel Guides ');
        $apiBData = $this->fetchApiData(self::API_B_URL, 'Adventure Tourists ');
         
        if ($apiAData !== null) {
            $normalizedApiA = $this->normalizeApiAData($apiAData);
            $combinedData = array_merge($combinedData, $normalizedApiA);
        }
        
        if ($apiBData !== null) {
            $normalizedApiB = $this->normalizeApiBData($apiBData);
            $combinedData = array_merge($combinedData, $normalizedApiB);
        }
           
        $this->logErrors();
        
        return $combinedData;
    }
     
    private function logInfo(string $message): void 
    { 
        echo nl2br("API Information:- $message\n");
    }
    
    private function logErrors(): void 
    {
        if (empty($this->errorLog)) {
            return;
        }
        
        $logFile = 'error_log_' . date('Y-m-d') . '.txt';
        $logContent = "Travel data aggregator error log \n";
        
        foreach ($this->errorLog as $error) {
            $logContent .= "[{$error['timestamp']}] API: {$error['api']} - {$error['error']}\n";
        }
        
        file_put_contents($logFile, $logContent, FILE_APPEND | LOCK_EX);
        echo nl2br("\n Errors logged to: $logFile \n");
    }
    
    public function outputAsJson(array $data): string 
    { 
        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
         
}

 
echo nl2br("\n Universal Travel Data Aggregator \n\n"); 

$aggregator = new TravelDataAggregator();
$combinedData = $aggregator->aggregateData();

echo nl2br("\n RESULTS \n");
echo nl2br("Total records processed: " . count($combinedData) . "\n\n");
   
echo nl2br(" JSON OUTPUT \n");
echo "<pre>" . $aggregator->outputAsJson($combinedData) . "</pre>";


?>



