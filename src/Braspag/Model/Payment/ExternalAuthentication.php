<?php

namespace Braspag\Model\Payment;

use Braspag\Lib\Hydrator;

class ExternalAuthentication
{
    /**
     * @var string|null
     */
    private $cavv;

    /**
     * @var string|null
     */
    private $xid;

    /**
     * @var string|null
     */
    private $eci;

    /**
     * @var string|null
     */
    private $version;

    /**
     * @var string|null
     */
    private $referenceId;

    /**
     * @return array
     */
    public function toArray()
    {
        return [
            'cavv' => $this->getCavv(),
            'xid' => $this->getXid(),
            'eci' => $this->getEci(),
            'version' => $this->getVersion(),
            'referenceId' => $this->getReferenceId(),
        ];
    }

    public function __construct($options = [])
    {
        Hydrator::hydrate($this, $options);
    }

    /**
     * @return string|null
     */
    public function getCavv()
    {
        return $this->cavv;
    }

    /**
     * @param string|null $cavv
     * @return ExternalAuthentication
     */
    public function setCavv($cavv)
    {
        $this->cavv = $cavv;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getXid()
    {
        return $this->xid;
    }

    /**
     * @param string|null $xid
     * @return ExternalAuthentication
     */
    public function setXid($xid)
    {
        $this->xid = $xid;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getEci()
    {
        return $this->eci;
    }

    /**
     * @param string|null $eci
     * @return ExternalAuthentication
     */
    public function setEci($eci)
    {
        $this->eci = $eci;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getVersion()
    {
        return $this->version;
    }

    /**
     * @param string|null $version
     * @return ExternalAuthentication
     */
    public function setVersion($version)
    {
        $this->version = $version;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getReferenceId()
    {
        return $this->referenceId;
    }

    /**
     * @param string|null $referenceId
     * @return ExternalAuthentication
     */
    public function setReferenceId($referenceId)
    {
        $this->referenceId = $referenceId;
        return $this;
    }
}
