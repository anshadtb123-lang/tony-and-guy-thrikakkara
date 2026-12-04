<?php
require dirname(__DIR__,2).'/toni-private/app.php';
$s=site();$services=items('services');$photos=items('gallery');
$call=esc(tel($s));$map='https://maps.app.goo.gl/rrVfbXkMyTyyiboKA';
$whatsapp='https://wa.me/919995154950?text=Hi%20Toni%26Guy%20Thrikkakara%2C%20I%20would%20like%20to%20enquire%20about%20an%20appointment.';
$socials=[
    ['name'=>'Instagram','label'=>'Follow Toni&Guy Thrikkakara on Instagram','url'=>'https://www.instagram.com/toniandguy_thrikkakara?lqvp=ODZwbW93OXo0N3E0'],
    ['name'=>'Facebook','label'=>'Follow Toni&Guy Thrikkakara on Facebook','url'=>'https://www.facebook.com/share/1BNFrHf4no/'],
    ['name'=>'YouTube','label'=>'Watch Toni&Guy Thrikkakara on YouTube','url'=>'https://www.youtube.com/@ToniandGuyThrikkakara'],
    ['name'=>'WhatsApp','label'=>'Chat with Toni&Guy Thrikkakara on WhatsApp','url'=>$whatsapp],
];
function socialIcon(string $name,int $size=20):string{
    $attrs='width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" aria-hidden="true" focusable="false"';
    return match($name){
        'Instagram'=>'<svg '.$attrs.' fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" stroke="none"/></svg>',
        'Facebook'=>'<svg '.$attrs.' fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.33-.04-1.56-.14-2.86-.14C11.93 2 10 3.66 10 6.7v2.8H7v4h3V22h4v-8.5Z"/></svg>',
        'YouTube'=>'<svg '.$attrs.' fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.95C17.93 4.75 12 4.75 12 4.75s-5.93 0-7.64.49A2.75 2.75 0 0 0 2.42 7.2 28.7 28.7 0 0 0 2 12a28.7 28.7 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.95c1.71.49 7.64.49 7.64.49s5.93 0 7.64-.49a2.75 2.75 0 0 0 1.94-1.95A28.7 28.7 0 0 0 22 12a28.7 28.7 0 0 0-.42-4.81ZM10 15.2V8.8l5.5 3.2-5.5 3.2Z"/></svg>',
        'WhatsApp'=>'<svg '.$attrs.'><path fill="none" stroke="currentColor" stroke-width="1.85" stroke-linejoin="round" d="M4.21 16.5A9 9 0 1 1 7.5 19.79L2.8 21.2Z"/><path fill="currentColor" d="M16.1 14.3c-.2-.1-1.3-.65-1.5-.72-.2-.08-.35-.1-.5.1-.15.22-.58.72-.7.87-.13.15-.26.17-.47.06-.22-.1-.92-.34-1.76-1.08-.65-.58-1.09-1.3-1.22-1.51-.13-.22-.01-.34.1-.45.1-.1.22-.26.33-.38.1-.13.14-.22.22-.37.07-.15.04-.28-.02-.4-.05-.1-.5-1.2-.68-1.64-.18-.43-.36-.37-.5-.38h-.42c-.15 0-.38.05-.58.27-.2.22-.77.75-.77 1.83 0 1.08.79 2.13.9 2.28.11.15 1.55 2.37 3.76 3.32.53.23.94.36 1.26.47.53.17 1.01.14 1.39.09.42-.06 1.3-.53 1.48-1.05.18-.52.18-.96.13-1.05-.06-.1-.2-.15-.42-.26Z"/></svg>',
        'Phone'=>'<svg '.$attrs.' fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>',
        default=>'',
    };
}
$m=marketing();
$keywordLines = preg_split('/\R/u', (string) query('SELECT keywords FROM ad_keywords WHERE id=1')->fetchColumn());
$keywords = [];
foreach ($keywordLines as $line) {
    $phrase = trim(trim($line), '"[]');
    if ($phrase !== '') $keywords[] = $phrase;
}
$title=$m['seo_title'] ?: 'Toni&Guy Hairdressing Thrikkakara | Hairdressing & Styling';
$description=$m['seo_description'] ?: $s['intro'];
$tracking=(bool)($m['ads_id'] || $m['ga_id'] || $m['pixel_id']);
if($tracking) {
    header("Content-Security-Policy: default-src 'self'; script-src 'self' https://www.googletagmanager.com https://connect.facebook.net https://www.googleadservices.com https://googleads.g.doubleclick.net; img-src 'self' data: https://*.google-analytics.com https://*.google.com https://*.google.co.in https://*.googleadservices.com https://*.googletagmanager.com https://*.doubleclick.net https://www.facebook.com; connect-src 'self' https://*.google-analytics.com https://*.analytics.google.com https://*.google.com https://*.google.co.in https://*.googletagmanager.com https://*.googleadservices.com https://*.doubleclick.net https://www.facebook.com https://connect.facebook.net; frame-src https://*.googletagmanager.com https://*.doubleclick.net; form-action 'self'; frame-ancestors 'none'; base-uri 'none'");
}
function book(array $s):string{return '<a class="btn booking" href="'.esc(destination($s['book_target'],$s)).'">'.esc($s['book_label']).' <span aria-hidden="true">↗</span></a>';}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=esc($title)?></title><meta name="description" content="<?=esc($description)?>">
<?php if ($keywords): ?><meta name="keywords" content="<?=esc(implode(', ', $keywords))?>"><?php endif ?>
<meta property="og:type" content="website"><meta property="og:title" content="<?=esc($title)?>"><meta property="og:description" content="<?=esc($description)?>">
<?php if($m['canonical']):?><link rel="canonical" href="<?=esc($m['canonical'])?>"><meta property="og:url" content="<?=esc($m['canonical'])?>"><meta property="og:image" content="<?=esc(rtrim($m['canonical'],'/').'/'.substr(media($s['hero']),strlen(BASE)))?>"><?php endif?>
<?php if($m['verification']):?><meta name="google-site-verification" content="<?=esc($m['verification'])?>"><?php endif?>
<?php if($tracking):?><script defer src="<?=esc(BASE)?>assets/measurement.js?v=3"></script><?php endif?><link rel="stylesheet" href="<?=esc(BASE)?>assets/site.css?v=4"><link rel="stylesheet" href="<?=esc(BASE)?>assets/guest-reviews.css?v=1"></head><body id="top"><a class="skip" href="#main">Skip to content</a>
<header class="mast"><a class="brand" href="#top" aria-label="Toni&amp;Guy Hairdressing Thrikkakara home"><img src="<?=esc(media($s['logo']))?>" alt="TONI&amp;GUY Hairdressing"></a><nav aria-label="Main navigation"><a href="#services">Services</a><a href="#salon">The salon</a><a href="#gallery">Gallery</a><a href="#contact">Contact</a></nav><?=book($s)?></header>
<main id="main"><section class="hero"><div class="hero-copy"><p class="eyebrow"><i></i> Thrikkakara, Kerala</p>
<h1><?php if($s['headline']==='Good hair starts in Thrikkakara.'):?>Good hair <br>starts in<br><em>Thrikkakara.</em><?php else:?><?=esc($s['headline'])?><?php endif?></h1><p class="intro"><?=esc($s['intro'])?></p><div class="actions"><?=book($s)?><a class="under" href="<?=esc(destination($s['explore_target'],$s))?>"><?=esc($s['explore_label'])?> <span aria-hidden="true">↓</span></a></div></div>
<picture><?php if($s['hero']==='assets/hero.webp'):?><source media="(max-width:700px)" srcset="<?=esc(BASE)?>assets/hero-mobile.webp"><?php endif?><img fetchpriority="high" width="1672" height="941" src="<?=esc(media($s['hero']))?>" alt="<?=esc($s['hero_alt'])?>"></picture></section>
<section id="services" class="section"><p class="eyebrow"><i></i> Services</p><div class="service-grid"><div><h2>The service <em>menu.</em></h2><img class="floor" loading="lazy" src="<?=esc(BASE)?>assets/styling-floor.webp" width="844" height="1500" alt="Stylists working beside tall mirrors on the salon floor"></div><div class="menu"><?php foreach($services as $r):?><details><summary><?=esc($r['name'])?><span aria-hidden="true"></span></summary><div class="details"><?php if($r['image']):?><img loading="lazy" src="<?=esc(media($r['image']))?>" alt="<?=esc($r['name'])?>"><?php endif?><p><?=esc($r['description'])?></p><a class="under" href="<?=$call?>" aria-label="Call to book <?=esc($r['name'])?>">Call to book <span aria-hidden="true">↗</span></a></div></details><?php endforeach?></div></div></section>
<section id="salon" class="story section"><p class="eyebrow"><i></i> The salon</p><div><h2>In <em>Thrikkakara.</em></h2><p><?=esc($s['story'])?></p></div></section>
<?php if($photos):?><section id="gallery" class="section gallery"><h2>Salon <em>gallery.</em></h2><div class="photos"><?php foreach($photos as $r):?><figure><img loading="lazy" src="<?=esc(media($r['image']))?>" alt="<?=esc($r['alt'])?>"><?php if($r['caption']):?><figcaption><?=esc($r['caption'])?></figcaption><?php endif?></figure><?php endforeach?></div></section><?php else:?><div id="gallery"></div><?php endif?>
<?php if($m['reviews_url']): $reviewCards=homepageReviews($m['reviews_url']); ?><section class="section review-strip" id="reviews" aria-labelledby="review-heading">
<a class="review-summary" href="<?=esc($m['reviews_url'])?>" target="_blank" rel="noopener"><?php if($reviewCards):?><strong><?=number_format(array_sum(array_column($reviewCards,'stars'))/count($reviewCards),1)?>/5</strong><?php endif?><b><span aria-hidden="true">★</span> Google</b><?php if($reviewCards):?> <span>Based on <?=count($reviewCards)?> featured reviews</span><?php endif?></a>
<div class="review-heading"><span class="quote-mark" aria-hidden="true"><i></i><i></i></span><h2 id="review-heading">What our<br>customers are<br>saying</h2>
<div class="review-controls" hidden><button type="button" aria-controls="review-track" aria-label="Previous reviews">←</button><input type="range" min="1" max="6" value="1" aria-label="Browse reviews" aria-controls="review-track"><button type="button" aria-controls="review-track" aria-label="Next reviews">→</button><span class="review-range" aria-live="polite"></span></div>
</div>
<?php renderReviewCards($reviewCards,$m['reviews_url']); ?>
<dialog class="review-reader" aria-labelledby="reader-name"><form method="dialog"><button autofocus aria-label="Close full review">×</button></form><h3 id="reader-name"></h3><p class="reader-rating"></p><blockquote></blockquote></dialog><script defer src="<?=esc(BASE)?>assets/reviews.js?v=2"></script></section><?php endif?>
<section id="contact" class="contact section"><div><p class="eyebrow"><i></i> Booking &amp; location</p><h2>Plan your <em>visit.</em></h2><p>The salon confirms appointments by phone or WhatsApp.</p><div class="contact-links"><a class="number" href="<?=$call?>"><?=esc($s['phone'])?> ↗</a><a class="under wa-link" href="<?=esc($whatsapp)?>" target="_blank" rel="noopener noreferrer"><?=socialIcon('WhatsApp',18)?>Chat on WhatsApp <span aria-hidden="true">↗</span></a></div></div><div class="address"><h3>Find the salon</h3><address><?=esc($s['address'])?></address><a class="under" href="<?=esc($map)?>" target="_blank" rel="noopener noreferrer">Get directions ↗</a><?php if($s['email']):?><h3>Email</h3><a href="mailto:<?=esc($s['email'])?>"><?=esc($s['email'])?></a><?php endif?></div></section></main><footer><span class="foot-brand">Toni&amp;Guy Hairdressing Thrikkakara</span><nav class="social-links" aria-label="Social media"><?php foreach($socials as $item):?><a href="<?=esc($item['url'])?>" target="_blank" rel="noopener noreferrer" aria-label="<?=esc($item['label'])?>" data-platform="<?=esc(strtolower($item['name']))?>"><?=socialIcon($item['name'])?></a><?php endforeach?></nav><div class="foot-meta"><?php if($tracking):?><button id="privacy-choice" hidden>Privacy choices</button><?php endif?><a href="#top">Back to top ↑</a></div></footer>
<div class="float-actions"><a class="float-btn call-float" href="tel:+919995154950" aria-label="Call Toni&amp;Guy Thrikkakara on +91 99951 54950" data-label="Call +91 99951 54950"><?=socialIcon('Phone',23)?></a><a class="float-btn wa-float" href="<?=esc($whatsapp)?>" target="_blank" rel="noopener noreferrer" aria-label="Chat with Toni&amp;Guy Thrikkakara on WhatsApp" data-label="Chat on WhatsApp"><?=socialIcon('WhatsApp',26)?></a></div>
<?php if($tracking):?><aside id="measurement" class="measurement" hidden aria-label="Optional measurement" data-ads="<?=esc($m['ads_id'])?>" data-label="<?=esc($m['ads_label'])?>" data-ga="<?=esc($m['ga_id'])?>" data-pixel="<?=esc($m['pixel_id'])?>">
<p>Allow optional analytics and advertising tags to measure visits and booking clicks?</p><div><button value="deny">Decline</button> <button value="allow">Allow</button></div></aside><?php endif?></body></html>
