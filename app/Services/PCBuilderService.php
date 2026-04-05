<?php

namespace App\Services;

use App\Models\PcComponent;
use App\Models\ComponentCompatibilityRule;

class PCBuilderService
{
    public function checkCompatibility(array $componentIds)
    {
        $components = PcComponent::whereIn('id', $componentIds)->with('product')->get();
        $issues = [];
        $messages = [];

        // Logic to check compatibility based on rules
        // For now, we'll implement a basic check (e.g., Processor Socket vs Motherboard Socket)

        $processor = $components->firstWhere('component_type', 'processor');
        $motherboard = $components->firstWhere('component_type', 'motherboard');

        if ($processor && $motherboard) {
            $cpuSocket = $processor->compatibility_info['socket'] ?? null;
            $mbSocket = $motherboard->compatibility_info['socket'] ?? null;

            if ($cpuSocket && $mbSocket && $cpuSocket !== $mbSocket) {
                $issues[] = 'processor_motherboard_mismatch';
                $messages[] = "Processor socket ($cpuSocket) does not match Motherboard socket ($mbSocket).";
            }
        }

        // Add more checks (RAM type, Wattage, etc.)

        return [
            'compatible' => empty($issues),
            'issues' => $issues,
            'messages' => $messages,
            'components' => $components
        ];
    }
}
