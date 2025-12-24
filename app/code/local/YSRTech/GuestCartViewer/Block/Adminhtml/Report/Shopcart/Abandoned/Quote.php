<?php
class YSRTech_GuestCartViewer_Block_Adminhtml_Report_Shopcart_Abandoned_Quote extends Mage_Adminhtml_Block_Widget_Grid_Container
{
    public function __construct()
    {
        $this->_blockGroup = 'ysrtech_guestcartviewer';
        $this->_controller = 'adminhtml_report_shopcart_abandoned_quote';
        
        $quoteId = $this->getRequest()->getParam('id');
        $quote = Mage::getModel('sales/quote')->load($quoteId);
        
        $headerText = $this->__('Abandoned Cart Items - Quote #%s', $quoteId);
        
        // Add customer email if available
        if ($quote->getCustomerEmail()) {
            $headerText .= ' (' . $quote->getCustomerEmail() . ')';
        }
        
        $this->_headerText = $headerText;
        
        parent::__construct();
        $this->_removeButton('add');
    }
    
    protected function _prepareLayout()
    {
        // Add back button
        $this->_addButton('back', array(
            'label'     => Mage::helper('adminhtml')->__('Back'),
            'onclick'   => 'setLocation(\'' . $this->getUrl('adminhtml/report_shopcart/abandoned') . '\')',
            'class'     => 'back',
        ));
        
        return parent::_prepareLayout();
    }
}