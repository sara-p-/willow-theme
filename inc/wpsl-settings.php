<?php

// Various settings to customize the WP Store Locator plugin

// Custom Marker Icons
function custom_admin_marker_dir() {
  
  $admin_marker_dir = get_stylesheet_directory() . '/assets/wpsl/images/';
  
  return $admin_marker_dir;
}
add_filter( 'wpsl_admin_marker_dir', 'custom_admin_marker_dir' );


define( 'WPSL_MARKER_URI', dirname( get_bloginfo( 'stylesheet_url') ) . '/assets/wpsl/images/' );


// Change the marker size
function custom_marker_props( $marker_props ) {
  
  $marker_props['scaledSize'] = '48,70'; // Set this to 50% of the original size
  $marker_props['origin'] = '0,0';
  $marker_props['anchor'] = '24,70';
  
  return $marker_props;
}
add_filter( 'wpsl_marker_props', 'custom_marker_props' );


// Load a custom template
function custom_templates( $templates ) {
  
  /**
   * The 'id' is for internal use and must be unique ( since 2.0 ).
   * The 'name' is used in the template dropdown on the settings page.
   * The 'path' points to the location of the custom template,
   * in this case the folder of your active theme.
  */
  $templates[] = array (
    'id'   => 'custom',
    'name' => 'Custom Searchbar Template',
    'path' => get_stylesheet_directory() . '/assets/wpsl/' . 'wpsl-templates/custom.php',
    );
    
  return $templates;
}
add_filter( 'wpsl_templates', 'custom_templates' );



// [wpsl_map] pop-up: send image, phone and links to the pop-up
function custom_cpt_info_window_meta_fields( $store_meta, $store_id ) {
  $phone = get_post_meta( $store_id, 'wpsl_phone', true );
  $url   = get_post_meta( $store_id, 'wpsl_url', true );

  $store_meta['thumb']     = get_the_post_thumbnail( $store_id, 'thumbnail', array( 'class' => 'wpsl-store-thumb' ) );
  $store_meta['phone']     = esc_html( $phone );
  $store_meta['phone_tel'] = esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) );

  // Store name links to the store's URL field; if that's empty, to its store page
  $store_meta['name_link'] = $url ? esc_url( $url ) : esc_url( get_permalink( $store_id ) );

  return $store_meta;
}
add_filter( 'wpsl_cpt_info_window_meta_fields', 'custom_cpt_info_window_meta_fields', 10, 2 );

// [wpsl_map] pop-up: image, linked name, address, linked phone
function custom_cpt_info_window_template() {
  $t  = '<div class="wpsl-info-window">' . "\r\n";
  $t .= '<p class="wpsl-no-margin">' . "\r\n";
  $t .= '<%= typeof thumb !== "undefined" ? thumb : "" %>' . "\r\n";
  $t .= '<% if ( typeof name_link !== "undefined" && name_link ) { %>' . "\r\n";
  $t .= '<strong class="wpsl-location-name"><a href="<%= name_link %>"><%= store %></a></strong>' . "\r\n";
  $t .= '<% } else { %>' . "\r\n";
  $t .= '<strong><%= store %></strong>' . "\r\n";
  $t .= '<% } %>' . "\r\n";
  $t .= '<span><%= address %></span>' . "\r\n";
  $t .= '<% if ( typeof address2 !== "undefined" && address2 ) { %><span><%= address2 %></span><% } %>' . "\r\n";
  $t .= '<span>' . wpsl_address_format_placeholders() . '</span>' . "\r\n";
  $t .= '</p>' . "\r\n";
  $t .= '<% if ( typeof phone !== "undefined" && phone ) { %>' . "\r\n";
  $t .= '<p class="wpsl-contact-details"><span><a href="tel:<%= phone_tel %>"><%= phone %></a></span></p>' . "\r\n";
  $t .= '<% } %>' . "\r\n";
  $t .= '</div>' . "\r\n";

  return $t;
}
add_filter( 'wpsl_cpt_info_window_template', 'custom_cpt_info_window_template' );