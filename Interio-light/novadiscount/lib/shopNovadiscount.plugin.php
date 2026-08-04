<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

class shopNovadiscountPlugin extends shopPlugin {

public function checker() {

if (isset($_SERVER ['HTTP_REFERER']) && (
   strpos($_SERVER ['HTTP_REFERER'], 'http://localhost:8888/brand') !== false ||
   strpos($_SERVER ['HTTP_REFERER'], 'http://localhost:8888/brand/') !== false
)) {
   if (!isset($_COOKIE["discount_id"])) {
      $discount_id = bin2hex(random_bytes(16));
      setcookie("discount_id", $discount_id, time() + 86400 * 30, '/' );

      $model = new shopNovadiscountVisitorsModel();
      $records = $model->insert([
            'discount_id' => $discount_id,
            'time' => date('Y-m-d H:i:s')
      ]);

      $html = '';

      return $html;

   } else {
   if(isset($_COOKIE["discount_id"])) {
      return '<div>Your cookie has been already set</div>';
   }
}
}
}

public function discount(&$params) {

   try {
      if(!empty($_COOKIE["discount_id"])) {
      $discount = 0;

      foreach($params['order']['items'] as $item) {
         $discount += $item['price'] * $item['quantity'] * 0.1;
      }

      return [
      'discount' => $discount,
      'description' => 'Скидка применена'
      ];

   } } catch(\Throwable $e) {
      waLog::log(
         '[' . date('Y-m-d H:i:s') . '] Discount method error' . $e->getMessage() .
         "\n Trace \n" . $e->getTraceAsString(),
         'discount.log'
      );

      return [
         'discount' => 0,
         'description' => '',
      ];
   }
}


public function renderBannerCSS() {

  $this->addCss('css/novaBanner.css');

}


public function renderBanner() {

   try {

   $view = wa()->getView();

   return $content = $view->fetch($this->path . '/templates/novaBanner.html');

   if (!file_exists($content)) {
            waLog::log("Banner template not found: $content", "discount.log");
            return '';
        }

} catch(\Throwable $e) {
   waLog::log(
         '[' . date('Y-m-d H:i:s') . '] Discount method is ERROR: ' . $e->getMessage() .
         "\n Trace \n" . $e->getTraceAsString(),
         'discount.log'
      );
   }
}
}
