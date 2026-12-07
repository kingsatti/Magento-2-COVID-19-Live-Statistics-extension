<?php
/**
 * Covid19 Module
 *
 * @category    QaisarSatti
 * @package     QaisarSatti_Covid19
 * @author      Muhammad Qaisar Satti
 * @Email       qaisarssatti@gmail.com
 *
 */
namespace QaisarSatti\Covid19\Helper;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    const COVID19_MODULE_ENABLED     = 'qaisarsatti_convid19/general/enabled';
    const COVID19_MODULE_ALLENABLED  = 'qaisarsatti_convid19/general/allenabled';
    const COVID19_MODULE_COUNTRY     = 'qaisarsatti_convid19/general/country';


    public function __construct(
        \Magento\Framework\App\Helper\Context $context
    ) {
        parent::__construct($context);
    }
    public function getEnabled()
    {
        return $this->scopeConfig->getValue(
            self::COVID19_MODULE_ENABLED,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
    public function getAllEnabled()
    {
        return$this->scopeConfig->getValue(
            self::COVID19_MODULE_ALLENABLED,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
    public function getCountry()
    {
        return$this->scopeConfig->getValue(
            self::COVID19_MODULE_COUNTRY,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }


    
}
