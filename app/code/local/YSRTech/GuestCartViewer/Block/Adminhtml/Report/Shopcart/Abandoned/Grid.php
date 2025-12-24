<?php
class YSRTech_GuestCartViewer_Block_Adminhtml_Report_Shopcart_Abandoned_Grid extends Mage_Adminhtml_Block_Report_Shopcart_Abandoned_Grid
{
    /**
     * Get row URL - conditionally link to customer view or quote viewer
     *
     * @param Varien_Object $row
     * @return string|false
     */
    public function getRowUrl($row)
    {
        if ($row->getCustomerId()) {
            // Logged-in customer - go to customer view with cart tab
            return $this->getUrl('adminhtml/customer/edit', array(
                'id' => $row->getCustomerId(),
                'active_tab' => 'cart'
            ));
        } else {
            // Guest cart - go to custom quote viewer
            $quoteId = $row->getEntityId() ? $row->getEntityId() : $row->getId();
            return $this->getUrl('adminhtml/shopcart_quote/view', array(
                'id' => $quoteId
            ));
        }
    }
}