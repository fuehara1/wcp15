<?php

/**
 *
 * Biscolab Laravel ReCaptcha configuration file
 * MIT License @ https://github.com/biscolab/laravel-recaptcha/blob/master/LICENSE
 * author: Roberto Belotti - info@robertobelotti.com
 * web : robertobelotti.com, github.com/biscolab
 *
 * To configure correctly please visit https://developers.google.com/recaptcha/docs/start
 *
 */
switch(env('APP_ENV')) {
   case 'local':
      return [
      
      	/**
      	 *
      	 * The site key
      	 * get site key @ www.google.com/recaptcha/admin
      	 *
      	 */
          'api_site_key'      => '6LewFMocAAAAAPg0KGupgdtEpU_uAVx7c83ZO4wl', //Prod - Cuenta creada por Castelli
      							
      
      	/**
      	 *
      	 * The secret key
      	 * get secret key @ www.google.com/recaptcha/admin
      	 *
      	 */    
          'api_secret_key'    => '6LewFMocAAAAAMxJzZZ3QPFVMxfe_SDAOeasKj0w', //Prod - Cuenta creada por Castelli
      							
      
          /**
           *
           * ReCATCHA version
           * Supported: "v2", "invisible",
           *
           * get more info @ https://developers.google.com/recaptcha/docs/versions
           *
           */
          'version'			=> 'v2'  
      ];
      break;

   case 'test':
      return [
      
      	/**
      	 *
      	 * The site key
      	 * get site key @ www.google.com/recaptcha/admin
      	 *
      	 */
          'api_site_key'      => '6LeTGcocAAAAAEripc7PXf8Rz8I7nxuiRVEg_6yM', //Prod - Cuenta creada por Castelli
      							
      
      	/**
      	 *
      	 * The secret key
      	 * get secret key @ www.google.com/recaptcha/admin
      	 *
      	 */    
          'api_secret_key'    => '6LeTGcocAAAAAGY9rmm621zuFIyhretiJV_AkZRx', //Prod - Cuenta creada por Castelli
      							
      
          /**
           *
           * ReCATCHA version
           * Supported: "v2", "invisible",
           *
           * get more info @ https://developers.google.com/recaptcha/docs/versions
           *
           */
          'version'			=> 'v2'  
      ];
      break;

   case 'prod':
      return [
      
      	/**
      	 *
      	 * The site key
      	 * get site key @ www.google.com/recaptcha/admin
      	 *
      	 */
          'api_site_key'      => '6LeKGsocAAAAAJTEs_AO3L0ljjGkrwgzraCLiEd9', //Prod - Cuenta creada por Castelli
      							
      
      	/**
      	 *
      	 * The secret key
      	 * get secret key @ www.google.com/recaptcha/admin
      	 *
      	 */    
          'api_secret_key'    => '6LeKGsocAAAAAOjvLKI2OHbYmEsULE7sT_QbRt3s', //Prod - Cuenta creada por Castelli
      							
      
          /**
           *
           * ReCATCHA version
           * Supported: "v2", "invisible",
           *
           * get more info @ https://developers.google.com/recaptcha/docs/versions
           *
           */
          'version'			=> 'v2'  
      ];
      break;
}
