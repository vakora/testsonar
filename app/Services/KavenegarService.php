<?php

namespace App\Services;

use Kavenegar\KavenegarApi;
use Illuminate\Support\Facades\Log;

class KavenegarService
{
    protected $api;

    public function __construct()
    {
        $apiKey = config('services.kavenegar.api_key');
        if (!$apiKey) {
            throw new \Exception("Kavenegar API key is not configured.");
        }
        $this->api = new KavenegarApi($apiKey);
    }

    /**
     * Send an OTP using the Kavenegar lookup method.
     *
     * @param string $mobile The recipient's mobile number.
     * @param string $otp The OTP to send.
     * @param string $template The Kavenegar lookup template name.
     * @return array The API response.
     * @throws \Exception If the API call fails.
     */
    public function sendOtp(string $mobile, string $otp, string $template = 'mafiyaroyal'): array
    {
        $result = null; // Initialize $result outside the try block

        try {
            // Pass null for the optional tokens to satisfy the minimum argument count
            // Corrected parameter order: template is the 3rd required argument
            $result = $this->api->VerifyLookup($mobile, $otp, null, null, $template);

            // Log the entire Kavenegar API response for debugging (Optional, but good for understanding responses)
            Log::info("Kavenegar API response for {$mobile}: " . json_encode($result));

            // Assuming success if no exception is thrown by the API call
            Log::info("OTP sending process initiated for {$mobile} using Kavenegar template {$template}.");

            // While we are not checking the status, it's good practice to return the result
            return $result;
        } catch (\Kavenegar\Exceptions\ApiException $e) {
            $errorMessage = "Kavenegar API Exception: " . $e->getMessage();
            if ($result !== null) {
                $errorMessage .= " Response: " . json_encode($result);
            }
            Log::error("Kavenegar API Exception sending OTP to {$mobile}: " . $e->getMessage());
            throw new \Exception($errorMessage);
        } catch (\Kavenegar\Exceptions\HttpException $e) {
            $errorMessage = "Kavenegar HTTP Exception: " . $e->getMessage();
            if ($result !== null) {
                $errorMessage .= " Response: " . json_encode($result);
            }
            Log::error("Kavenegar HTTP Exception sending OTP to {$mobile}: " . $e->getMessage());
            throw new \Exception($errorMessage);
        } catch (\Exception $e) {
            $errorMessage = "General Exception: " . $e->getMessage();
            if ($result !== null) {
                $errorMessage .= " Response: " . json_encode($result);
            }
            Log::error("General Exception sending OTP to {$mobile}: " . $e->getMessage());
            throw new \Exception($errorMessage);
        }
    }
}
