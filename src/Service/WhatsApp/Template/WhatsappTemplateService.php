<?php

namespace App\Service\WhatsApp\Template;

use App\Entity\Interfacable\CommonRenterInfoInterface;
use App\Model\Booking\BookingInfo;
use ReflectionClass;
use ReflectionMethod;

class WhatsappTemplateService
{
    /**
     * Get available variables for WhatsApp templates
     * 
     * @return array
     */
    public function getAvailableVariables(): array
    {
        $variables = [];

        // Renter variables
        $variables['Renter'] = $this->extractEntityFields(CommonRenterInfoInterface::class, 'renter');

        // Booking variables
        $variables['Booking'] = $this->extractEntityFields(BookingInfo::class, 'booking');

        return $variables;
    }
    
    /**
     * Extract getter methods from an entity class
     * 
     * @param string $entityClass
     * @param string $prefix
     * @return array
     */
    private function extractEntityFields(string $entityClass, string $prefix): array
    {
        $fields = [];
        $reflection = new ReflectionClass($entityClass);
        
        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if (strpos($method->getName(), 'get') === 0 && 
                $method->getNumberOfParameters() === 0 &&
                !$this->shouldExcludeMethod($method)) {
                
                $fieldName = lcfirst(substr($method->getName(), 3));
                $variableName = '[' . $prefix . '.' . $fieldName . ']';
                $displayName = ucfirst(str_replace('_', ' ', $fieldName));
                
                $fields[$variableName] = $displayName;
            }
        }
        
        return $fields;
    }
    
    /**
     * Check if a method should be excluded based on annotations
     * 
     * @param ReflectionMethod $method
     * @return bool
     */
    private function shouldExcludeMethod(ReflectionMethod $method): bool
    {
        $docComment = $method->getDocComment();
        
        if ($docComment === false) {
            return false;
        }
        
        // Check for @ExcludeFromWhatsapp annotation
        return strpos($docComment, '@ExcludeFromWhatsappVariableExtraction') !== false;
    }
    
    /**
     * Get flattened variables list for select options
     * 
     * @return array
     */
    public function getFlattenedVariables(): array
    {
        $variables = $this->getAvailableVariables();
        $flattened = [];
        
        foreach ($variables as $category => $fields) {
            foreach ($fields as $variable => $displayName) {
                $flattened[$variable] = $category . ' - ' . $displayName . ': ' . $variable;
            }
        }
        
        return $flattened;
    }


    /**
     * Replace placeholders like [renter.fullName] or [booking.reference] in Whatsapp content.
     */
    public function renderTemplateContent(string $content, BookingInfo $booking): string
    {
        $context = [
            'renter' => $booking->getRenter(),
            'booking' => $booking,
        ];

        $replaced = preg_replace_callback('/\[(renter|booking)\.([a-zA-Z0-9_]+)\]/', function (array $matches) use ($context) {
            $group = $matches[1];
            $field = $matches[2];
            $target = $context[$group] ?? null;
            if ($target === null) {
                return '';
            }
            $getter = 'get' . ucfirst($field);
            if (!method_exists($target, $getter)) {
                return '';
            }
            $value = $target->$getter();
            if ($value instanceof \DateTimeInterface) {
                return $value->format('d/m/Y H:i');
            }
            if (is_object($value)) {
                return method_exists($value, '__toString') ? (string)$value : '';
            }
            if (is_array($value)) {
                return '';
            }
            return (string)($value ?? '');
        }, $content);

        return trim((string)$replaced);
    }
}
