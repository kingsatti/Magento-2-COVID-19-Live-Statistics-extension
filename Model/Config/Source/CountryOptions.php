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
namespace QaisarSatti\Covid19\Model\Config\Source;

/**
 * @api
 * @since 100.0.2
 */
class CountryOptions implements \Magento\Framework\Option\ArrayInterface
{
    protected $ppFactory;
    public function __construct(
        \Magento\Cms\Model\ResourceModel\Page\CollectionFactory $ppFactory
    )
    {
        $this->ppFactory = $ppFactory;
    }
    /**
     * Options getter
     *
     * @return array
     */
    public function toOptionArray()
    {
        $ppCollection = $this->ppFactory->create();

        $options = array();
        $serviceUrl = 'https://corona.lmao.ninja/countries';
        $data= json_decode(file_get_contents($serviceUrl));
        foreach ($data as $key => $dat)
        {
            $options[] = ['label' => $dat->country,  'value' => $dat->country ];
        }
        return $options;
    }

    public  function getOptionArray()
    {
        $ppCollection = $this->tabFactory->create();
        $options = array();
        $serviceUrl = 'https://corona.lmao.ninja/countries';
        $data= json_decode(file_get_contents($serviceUrl));
        foreach ($data as $key => $dat)
        {
            $options[] = ['label' => $dat->country,  'value' => $dat->country ];
        }
        return $options;
    }

}
