<?php

// Generated from lang/source/shop.txt. Edit that file, then run: composer lang

return array (
  'cart' => 
  array (
    'title' => '您的购物车',
    'added' => '已加入购物车',
    'empty' => '购物车是空的',
    'empty_body' => '请先选择课程。如不确定，可先预约免费咨询。',
    'remove' => '移除',
    'remove_item' => '移除 :name',
    'coupon' => '优惠码',
    'apply' => '使用',
    'coupon_hint' => '示例优惠码：WELCOME10 可用，OLD5 已过期。',
    'coupon_ok' => '已使用优惠码 :code',
    'coupon_bad' => '找不到此优惠码，请检查拼写。',
    'coupon_old' => '此优惠码已过期。',
    'summary' => '订单摘要',
    'subtotal' => '小计',
    'discount' => '折扣',
    'total' => '应付总额',
    'checkout' => '去结账',
    'keep' => '继续浏览',
  ),
  'checkout' => 
  array (
    'title' => '结账',
    'you' => '您的信息',
    'you_hint' => '课程将在此邮箱对应的账户中开通。',
    'pay' => '选择付款方式',
    'method' => 
    array (
      'bkash' => '跳转至 bKash，在那里输入 PIN 确认。',
      'nagad' => '跳转至 Nagad，在那里输入 PIN 确认。',
      'card' => '跳转至安全的银行卡页面，我们看不到您的卡号。',
    ),
    'card' => '银行卡',
    'agree' => '我同意服务条款和退款政策',
    'button' => '支付 :amount',
    'working' => '正在打开付款页面…',
    'demo' => '原型：请选择想查看的结果。',
  ),
  'result' => 
  array (
    'success' => '付款成功，课程已开通',
    'success_body' => '收据已发送到您的邮箱，现在就可以开始第一节课。',
    'success_cta' => '开始学习',
    'failed' => '付款未成功',
    'failed_body' => '未扣款。请检查余额或限额后重试，或选择其他付款方式。',
    'failed_cta' => '重试',
    'pending' => '正在等待付款确认',
    'pending_body' => '可能需要几分钟，请勿重复付款。课程开通后我们会发邮件通知您。',
    'pending_cta' => '重新查询',
    'order' => '订单编号',
    'method' => '付款方式',
    'help' => '需要帮助？请把此订单编号发给我们。',
  ),
  'auth' => 
  array (
    'login' => '登录后继续学习',
    'need' => '请先登录。',
    'forgot' => '忘记密码？',
    'no_account' => '还没有账户？',
    'has_account' => '已有账户？',
    'register' => '创建学员账户',
    'name_hint' => '请按希望在证书上显示的方式填写。',
    'password_hint' => '至少 8 个字符',
    'show' => '显示密码',
    'forgot_title' => '重设密码',
    'forgot_body' => '输入邮箱，我们会发送重设密码的链接。',
    'send_link' => '发送链接',
    'sent' => '请查看邮箱',
    'sent_body' => '如果该邮箱已注册，链接即将送达。请同时查看垃圾邮件文件夹。',
    'sign' => 
    array (
      0 => '从上次停下的地方继续',
      1 => '证书保存在这里',
      2 => '订单和收据也在这里',
    ),
  ),
  'maintenance' => 
  array (
    'title' => '网站正在更新',
    'body' => '请稍后再来。您的课程和证书都很安全。如果现在有直播课，请使用邮件中的链接。',
  ),
);
