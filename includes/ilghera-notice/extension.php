<?php
/**
 * ilGhera Notice class extension
 *
 * @author ilGhera
 * @package ilghera-notice/ 
 * @since 1.0.1
 */

/* The extension */
class WCCD_Notice extends Ilghera_Notice {

    /**
     * The construct
     */
    public function __construct() {

        $this->products[] = array(
            'name' => 'ilGhera Carta Docente for WooCommerce - Premium',
            'slug' => 'woocommerce-carta-docente-premium',
            'sign' => 'wccd',
            'domain' => '',
        );

        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );

        $this->check_license();

    }

}
new WCCD_Notice();

