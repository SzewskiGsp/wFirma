<?php

namespace Webit\WFirmaSDK\Invoices;

use JMS\Serializer\Annotation as JMS;

/**
 * eparagony.pl delivery details of a fiscal receipt (receipt_fiscal_normal, receipt_fiscal_bill).
 * Saved only when "Automatyczne wysyłanie eparagonu do klienta" is enabled in wFirma.
 */
final class EreceiptIntegrationReceipt
{
    /**
     * @var string
     * @JMS\Type("string")
     * @JMS\SerializedName("email_to_auto_send")
     * @JMS\Groups({"request"})
     */
    private $emailToAutoSend;

    /**
     * @param string $emailToAutoSend
     */
    public function __construct($emailToAutoSend)
    {
        $this->emailToAutoSend = (string)$emailToAutoSend;
    }

    /**
     * @return string
     */
    public function emailToAutoSend()
    {
        return $this->emailToAutoSend;
    }
}
