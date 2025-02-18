<?php
namespace App\Http\Controllers\Test;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;

class AiController extends Controller
{
    public function index()
    {
        try {
            $days = 7;
            
            // Use dynamic Python path based on OS
            $pythonPath = PHP_OS_FAMILY === 'Windows' 
                ? 'C:\Users\HP ProDesk\AppData\Local\Programs\Python\Python313\python.exe' 
                : 'python3';

            // AI model path
            $aiModelsPath = storage_path('ai_models');
            $scriptPath = storage_path('ai_models' . DIRECTORY_SEPARATOR . 'predict_7days_sales.py');

            // Log working directory
            Log::info("Script Path: " . $scriptPath);
            Log::info("Model Path: " . $aiModelsPath);

            // Ensure shell_exec() is available
            if (!function_exists('shell_exec')) {
                throw new \Exception("shell_exec() is disabled on this server.");
            }

            // Check if script & model exist
            if (!file_exists($scriptPath)) {
                throw new \Exception("Python script not found: " . $scriptPath);
            }

            if (!file_exists($aiModelsPath . DIRECTORY_SEPARATOR . 'sales_prediction_model.pkl')) {
                throw new \Exception("Model file not found.");
            }

            // Secure command execution
            //$command = escapeshellcmd("\"{$pythonPath}\" \"{$scriptPath}\" " . intval($days));
            $command = "\"{$pythonPath}\" \"{$scriptPath}\" " . intval($days);
            Log::info("Executing command: " . $command);

            // Run Python script
            $output = shell_exec($command);
            Log::info("Raw output: " . $output);

            // Parse JSON response
            $predictions = json_decode($output, true);
            if (!$predictions) {
                throw new \Exception("Failed to parse predictions: " . $output);
            }

            return response()->json([
                "success" => true,
                "predictions" => $predictions
            ]);

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
