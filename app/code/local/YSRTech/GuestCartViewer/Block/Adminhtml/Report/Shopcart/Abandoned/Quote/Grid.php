<?php
class YSRTech_GuestCartViewer_Block_Adminhtml_Report_Shopcart_Abandoned_Quote_Grid extends Mage_Adminhtml_Block_Widget_Grid
{
    public function __construct()
    {
        parent::__construct();
        $this->setId('abandonedQuoteItemsGrid');
        $this->setDefaultSort('item_id');
        $this->setSaveParametersInSession(false);
        $this->setPagerVisibility(false);
        $this->setFilterVisibility(false);
    }

    protected function _prepareCollection()
    {
        $quoteId = $this->getRequest()->getParam('id');
        
        // Try loading the quote with different methods
        $quote = Mage::getModel('sales/quote')->loadByIdWithoutStore($quoteId);
        
        if (!$quote->getId()) {
            $quote = Mage::getModel('sales/quote')->load($quoteId);
        }
        
        if (!$quote->getId()) {
            $quote = Mage::getModel('sales/quote')->getCollection()
                ->addFieldToFilter('entity_id', $quoteId)
                ->getFirstItem();
        }
        
        if (!$quote->getId()) {
            Mage::getSingleton('adminhtml/session')->addError('Quote #' . $quoteId . ' not found.');
            $collection = new Varien_Data_Collection();
        } else {
            $collection = Mage::getResourceModel('sales/quote_item_collection')
                ->setQuote($quote);
        }
        
        $this->setCollection($collection);
        return parent::_prepareCollection();
    }

    protected function _prepareColumns()
    {
        $this->addColumn('product_id', array(
            'header' => 'Product ID',
            'index' => 'product_id',
            'width' => '80px',
        ));

        $this->addColumn('name', array(
            'header' => 'Product Name',
            'index' => 'name',
        ));

        $this->addColumn('sku', array(
            'header' => 'SKU',
            'index' => 'sku',
        ));

        $this->addColumn('qty', array(
            'header' => 'Qty',
            'index' => 'qty',
            'width' => '60px',
        ));

        $this->addColumn('price', array(
            'header' => 'Price',
            'index' => 'price',
            'type' => 'currency',
            'currency_code' => Mage::app()->getStore()->getBaseCurrencyCode(),
        ));

        $this->addColumn('row_total', array(
            'header' => 'Subtotal',
            'index' => 'row_total',
            'type' => 'currency',
            'currency_code' => Mage::app()->getStore()->getBaseCurrencyCode(),
        ));

        return parent::_prepareColumns();
    }
    
    public function getRowUrl($row)
    {
        return false;
    }
}