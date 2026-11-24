<?php

namespace App\Services;

use App\Models\Business;
use App\Models\GenerationAuditLog;

class ConflictDetectionService
{
    /**
     * Inspect all gathered data across files, links, and search, and detect any disagreements
     */
    public function detectConflicts(Business $business, array $sourcesData): array
    {
        $conflicts = [];

        // 1. Check Phone Numbers
        $phonesFound = $this->extractFieldFromSources($sourcesData, 'phone');
        if (count($phonesFound) > 1) {
            $uniquePhones = $this->deduplicateValues($phonesFound);
            if (count($uniquePhones) > 1) {
                $conflicts[] = [
                    'id' => 'phone_conflict',
                    'field' => 'phone',
                    'label' => 'Phone Number Disagreement',
                    'question' => 'Multiple conflicting phone numbers were discovered across your sources. Which phone number should be displayed on the website?',
                    'options' => $uniquePhones,
                    'status' => 'unresolved',
                    'selected_value' => null,
                ];
            }
        }

        // 2. Check Physical Addresses
        $addressesFound = $this->extractFieldFromSources($sourcesData, 'address');
        if (count($addressesFound) > 1) {
            $uniqueAddresses = $this->deduplicateValues($addressesFound);
            if (count($uniqueAddresses) > 1) {
                $conflicts[] = [
                    'id' => 'address_conflict',
                    'field' => 'address',
                    'label' => 'Address Disagreement',
                    'question' => 'Different business addresses were found between your documents and online profiles. Which address is correct?',
                    'options' => $uniqueAddresses,
                    'status' => 'unresolved',
                    'selected_value' => null,
                ];
            }
        }

        // 3. Check Operating Hours
        $hoursFound = $this->extractFieldFromSources($sourcesData, 'hours');
        if (count($hoursFound) > 1) {
            $uniqueHours = $this->deduplicateValues($hoursFound);
            if (count($uniqueHours) > 1) {
                $conflicts[] = [
                    'id' => 'hours_conflict',
                    'field' => 'hours',
                    'label' => 'Business Hours Disagreement',
                    'question' => 'Operating hours differ between sources. Which schedule should your website display?',
                    'options' => $uniqueHours,
                    'status' => 'unresolved',
                    'selected_value' => null,
                ];
            }
        }

        // 4. Check Email Addresses
        $emailsFound = $this->extractFieldFromSources($sourcesData, 'email');
        if (count($emailsFound) > 1) {
            $uniqueEmails = $this->deduplicateValues($emailsFound);
            if (count($uniqueEmails) > 1) {
                $conflicts[] = [
                    'id' => 'email_conflict',
                    'field' => 'email',
                    'label' => 'Email Address Disagreement',
                    'question' => 'More than one contact email address was found. Which one should receive customer inquiries?',
                    'options' => $uniqueEmails,
                    'status' => 'unresolved',
                    'selected_value' => null,
                ];
            }
        }

        $hasConflicts = count($conflicts) > 0;

        // Update business record
        $business->update([
            'conflicts' => $conflicts,
            'has_unresolved_conflicts' => $hasConflicts,
        ]);

        if ($hasConflicts) {
            GenerationAuditLog::create([
                'business_id' => $business->id,
                'action' => 'conflict_detected',
                'status' => 'warning',
                'details' => [
                    'conflicts_count' => count($conflicts),
                    'fields_conflicted' => array_column($conflicts, 'field'),
                    'message' => 'Golden Rule check: Multiple conflicting facts identified. Requesting user clarification.',
                ],
            ]);
        }

        return $conflicts;
    }

    /**
     * Resolve a conflict with user-chosen value
     */
    public function resolveConflict(Business $business, string $conflictId, string $chosenValue): array
    {
        $conflicts = $business->conflicts ?: [];
        $fieldToUpdate = null;

        foreach ($conflicts as &$c) {
            if ($c['id'] === $conflictId) {
                $c['status'] = 'resolved';
                $c['selected_value'] = $chosenValue;
                $fieldToUpdate = $c['field'];
                break;
            }
        }

        // Check if all conflicts resolved
        $unresolvedCount = count(array_filter($conflicts, fn($item) => ($item['status'] ?? 'unresolved') === 'unresolved'));

        $updates = [
            'conflicts' => $conflicts,
            'has_unresolved_conflicts' => $unresolvedCount > 0,
        ];

        // Apply chosen value directly to business record if relevant
        if ($fieldToUpdate && in_array($fieldToUpdate, ['phone', 'address', 'email'])) {
            $updates[$fieldToUpdate] = $chosenValue;
        }

        $business->update($updates);

        GenerationAuditLog::create([
            'business_id' => $business->id,
            'action' => 'conflict_resolved',
            'status' => 'success',
            'details' => [
                'conflict_id' => $conflictId,
                'field' => $fieldToUpdate,
                'chosen_value' => $chosenValue,
                'remaining_conflicts' => $unresolvedCount,
            ],
        ]);

        return [
            'conflicts' => $conflicts,
            'remaining_unresolved' => $unresolvedCount,
        ];
    }

    /**
     * Extract a named field across various sources
     */
    protected function extractFieldFromSources(array $sourcesData, string $field): array
    {
        $found = [];

        foreach ($sourcesData as $sourceName => $data) {
            if (!is_array($data)) continue;

            $val = $data[$field] ?? null;
            if (!empty($val)) {
                $found[] = [
                    'source' => $sourceName,
                    'value' => is_string($val) ? trim($val) : $val,
                ];
            }
        }

        return $found;
    }

    /**
     * Group and deduplicate values (ignoring minor punctuation/spaces)
     */
    protected function deduplicateValues(array $entries): array
    {
        $unique = [];
        $normalizedMap = [];

        foreach ($entries as $item) {
            $raw = is_array($item['value']) ? json_encode($item['value']) : (string)$item['value'];
            // Normalize for comparison
            $norm = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $raw));

            if (empty($norm)) continue;

            if (!isset($normalizedMap[$norm])) {
                $normalizedMap[$norm] = [
                    'value' => $item['value'],
                    'sources' => [$item['source']],
                ];
            } else {
                $normalizedMap[$norm]['sources'][] = $item['source'];
            }
        }

        foreach ($normalizedMap as $norm => $info) {
            $unique[] = [
                'value' => $info['value'],
                'source_description' => implode(', ', array_unique($info['sources'])),
            ];
        }

        return $unique;
    }
}
