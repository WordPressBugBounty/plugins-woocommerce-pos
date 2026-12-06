<?php

declare (strict_types=1);
namespace WCPOS\Vendor\Sentry\Serializer\Traits;

use WCPOS\Vendor\Sentry\Breadcrumb;
/**
 * @internal
 */
trait BreadcrumbSeralizerTrait
{
    /**
     * @return array<string, mixed>
     *
     * @phpstan-return array{
     *     type: string,
     *     category: string,
     *     level: string,
     *     timestamp: float,
     *     message?: string,
     *     data?: object
     * }
     */
    protected static function serializeBreadcrumb(Breadcrumb $breadcrumb) : array
    {
        $result = ['type' => $breadcrumb->getType(), 'category' => $breadcrumb->getCategory(), 'level' => $breadcrumb->getLevel(), 'timestamp' => $breadcrumb->getTimestamp()];
        $message = $breadcrumb->getMessage();
        if ($message !== null) {
            $result['message'] = $message;
        }
        if (!empty($breadcrumb->getMetadata())) {
            $result['data'] = (object) $breadcrumb->getMetadata();
        }
        return $result;
    }
}
