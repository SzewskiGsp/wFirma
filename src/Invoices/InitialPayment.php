<?php

namespace Webit\WFirmaSDK\Invoices;

use JMS\Serializer\Annotation as JMS;

/**
 * The "payment" field of invoices/add and invoices/edit: the date of the payment recorded together with
 * "alreadypaid_initial" (data płatności).
 */
final class InitialPayment
{
    /**
     * @var \DateTime
     * @JMS\Type("DateTime<'Y-m-d'>")
     * @JMS\SerializedName("date")
     * @JMS\XmlElement(cdata=false)
     * @JMS\Groups({"request"})
     */
    private $date;

    /**
     * @param \DateTime $date
     */
    public function __construct(\DateTime $date)
    {
        $this->date = $date;
    }

    /**
     * @return \DateTime
     */
    public function date()
    {
        return $this->date;
    }
}
