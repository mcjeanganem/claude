<?php
/**
 * Google Places API v2 (New) integration
 * Fetches rating and review count for establishments
 */
class GooglePlacesService {
    private $apiKey;
    private $maxRetries = 3;
    private $requestTimeout = 10;

    public function __construct($apiKey) {
        if (!$apiKey) {
            throw new Exception("Google Places API key not configured");
        }
        $this->apiKey = $apiKey;
    }

    /**
     * Fetch place details (rating + review count)
     * @param string $placeId Google Place ID
     * @return array ['success' => bool, 'rating' => float, 'nb_avis' => int, 'error' => string]
     */
    public function fetchPlaceDetails($placeId) {
        if (!$placeId) {
            return ['success' => false, 'error' => 'Place ID vide'];
        }

        $url = 'https://places.googleapis.com/v1/places/' . urlencode($placeId);
        $params = [
            'fields' => 'rating,userRatingCount',
            'key' => $this->apiKey
        ];

        try {
            $response = $this->makeRequest($url, $params);

            return [
                'success' => true,
                'rating' => isset($response['rating']) ? floatval($response['rating']) : null,
                'nb_avis' => isset($response['userRatingCount']) ? intval($response['userRatingCount']) : 0,
                'raw_data' => $response
            ];
        } catch (Exception $e) {
            Helpers::log('ERROR', 'Google API error: ' . $e->getMessage(), [
                'place_id' => $placeId
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Make HTTP request to Google API
     */
    private function makeRequest($url, $params = []) {
        $fullUrl = $url;
        if (!empty($params)) {
            $fullUrl .= '?' . http_build_query($params);
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $fullUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->requestTimeout,
            CURLOPT_HTTPHEADER => ['X-Goog-Api-Key: ' . $this->apiKey],
            CURLOPT_USERAGENT => 'GoogleReviewsDashboard/1.0',
            CURLOPT_SSL_VERIFYPEER => true
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new Exception("cURL error: $error");
        }

        if ($httpCode !== 200) {
            $body = json_decode($response, true);
            $message = $body['error']['message'] ?? "HTTP $httpCode";
            throw new Exception($message);
        }

        $data = json_decode($response, true);
        if (!is_array($data)) {
            throw new Exception("Invalid JSON response from Google API");
        }

        return $data;
    }
}
