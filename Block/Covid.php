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

namespace QaisarSatti\Covid19\Block;

class Covid extends \Magento\Framework\View\Element\Template
{
    protected $_coreRegistry = null;
    protected $_collectionFactory;
    protected $_productsFactory;

    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\HTTP\Client\Curl $curl,
        \QaisarSatti\Covid19\Helper\Data $helper,
        array $data = []
    ) {

        $this->_coreRegistry = $registry;
        $this->curlClient = $curl;
        $this->helper = $helper;
        parent::__construct($context, $data);
    }
    public function getAllRecord(){
        if($this->helper->getAllEnabled()):
            $serviceUrl = 'https://corona.lmao.ninja/v3/covid-19/all';
            $data= file_get_contents($serviceUrl);
            return json_decode($data); 
        else:

            return false;

        endif;    

        
    }
    public function getCountryRecord(){
        $allcountry = $this->helper->getCountry();
        $allcountry = explode(',', $allcountry);
        $countrydata = [];
        foreach ($allcountry as $key => $country) {
           $serviceUrl = 'https://corona.lmao.ninja/v3/covid-19/countries/'.$country;
            $data= file_get_contents($serviceUrl);
            $countrydata[] =json_decode($data); 
        }
            
            return $countrydata; 
       

        
    }
   


}