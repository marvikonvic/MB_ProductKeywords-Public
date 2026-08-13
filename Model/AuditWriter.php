<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

use Magento\Framework\Serialize\SerializerInterface;
use MB\ProductKeywords\Model\ResourceModel\Audit as AuditResource;

class AuditWriter
{
    public function __construct(
        private readonly AuditFactory $auditFactory,
        private readonly AuditResource $auditResource,
        private readonly SerializerInterface $serializer
    ) {
    }

    public function write(
        string $action,
        string $entityType,
        ?int $entityId,
        ?int $adminUserId,
        array $details = []
    ): void {
        $audit = $this->auditFactory->create();
        $audit->setData([
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'admin_user_id' => $adminUserId,
            'details' => $details !== [] ? $this->serializer->serialize($details) : null,
        ]);
        $this->auditResource->save($audit);
    }
}
