<?php
class YSRTech_GuestCartViewer_Adminhtml_Shopcart_QuoteController extends Mage_Adminhtml_Controller_Action
{
    public function viewAction()
    {
        $this->loadLayout();
        $this->_setActiveMenu('report/shopcart/abandoned');
        
        $quoteId = $this->getRequest()->getParam('id');
        
        // Try loading the quote
        $quote = Mage::getModel('sales/quote')->load($quoteId);
        
        // If not found, try loading by entity_id from sales_flat_quote
        if (!$quote->getId()) {
            $quote = Mage::getModel('sales/quote')->getCollection()
                ->addFieldToFilter('entity_id', $quoteId)
                ->getFirstItem();
        }
        
        if (!$quote->getId()) {
            $this->_getSession()->addError(
                $this->__('Quote #%s not found. It may have been converted to an order or deleted.', $quoteId)
            );
            $this->_redirect('adminhtml/report_shopcart/abandoned');
            return;
        }
        
        // Store quote in registry for blocks to access
        Mage::register('current_quote', $quote);
        
        $this->_title($this->__('Abandoned Cart Items'))
             ->_title($this->__('Quote #%s', $quoteId));
        
        $this->_addContent(
            $this->getLayout()->createBlock('ysrtech_guestcartviewer/adminhtml_report_shopcart_abandoned_quote')
        );
        
        $this->renderLayout();
    }
    
    protected function _isAllowed()
    {
        return Mage::getSingleton('admin/session')->isAllowed('report/shopcart/abandoned');
    }
}