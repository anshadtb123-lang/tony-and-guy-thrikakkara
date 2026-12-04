<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit(1);
require __DIR__.'/host.php';
try {
    $db=hostedDb();
    try {
        if ((int)$db->query('SELECT COUNT(*) FROM owners WHERE initial_password=0')->fetchColumn()>0) {
            // Schema upgrades are explicitly versioned here; avoid DDL on ordinary cold starts.
            $db->query('SELECT 1 FROM marketing,web_sessions,salon_media,ad_keywords,featured_reviews LIMIT 0');
            $db->prepare('UPDATE site SET address=? WHERE id=1 AND address=?')->execute([
                '1st Floor, Infinity Tower, Unichira, Edappally - Pukkattupady Road, Pipeline Rd, Thrikkakara, Edappally, Kochi, Keralam 682033',
                'Maymoonah Building, Kunnumpuram – Civil Station Road, above St. Francis Sales Depot, Thrikkakara, Kakkanad, Kerala 682030'
            ]);
            $db->prepare('UPDATE services SET name=? WHERE id=3 AND name=?')->execute(['Hair Spa or Rejuvenation','Hair Spa & Treatments']);
            $db->prepare('UPDATE ad_keywords SET keywords=REPLACE(keywords,?,?) WHERE id=1 AND INSTR(keywords,?)>0')->execute(['"hair spa Thrikkakara"','"hair spa or rejuvenation Thrikkakara"','"hair spa Thrikkakara"']);
            $db->prepare('UPDATE site SET hero_alt=? WHERE id=1 AND hero=? AND hero_alt=?')->execute(['TONI&GUY reception desk with illuminated shelves at the Thrikkakara salon','assets/hero.webp','A portrait of softly waved dark hair against the green salon arch.']);
            $db->prepare('UPDATE site SET phone=? WHERE id=1 AND phone IN (?,?)')->execute(['+91 99951 54950','+91 99951 47288','+919995147288']);
            exit(0);
        }
    } catch(PDOException $e) {
        if ($e->getCode()!=='42S02') throw $e;
    }
    if ((int)$db->query("SELECT GET_LOCK('salon_provision_v1',30)")->fetchColumn()!==1) throw new RuntimeException();
    $db->exec(file_get_contents(__DIR__.'/schema.sql'));
    $db->beginTransaction();
    if (!$db->query('SELECT COUNT(*) FROM site')->fetchColumn()) {
        $content=json_decode(file_get_contents(__DIR__.'/launch.json'),true,512,JSON_THROW_ON_ERROR);
        foreach (['site','services','gallery','marketing','ad_keywords','featured_reviews'] as $table) {
            foreach ($content[$table] as $row) {
                if(in_array($table,['marketing','ad_keywords'],true)) $db->exec('DELETE FROM '.$table.' WHERE id=1');
                $names=implode(',',array_map(fn($k)=>'`'.$k.'`',array_keys($row)));
                $marks=implode(',',array_fill(0,count($row),'?'));
                $db->prepare("INSERT INTO $table ($names) VALUES ($marks)")->execute(array_values($row));
            }
        }
        foreach ($content['uploads'] as $name=>$encoded) {
            $db->prepare('INSERT INTO salon_media(id,bytes) VALUES(?,?)')->execute([$name,base64_decode($encoded,true)]);
        }
    }
    if (!$db->query('SELECT COUNT(*) FROM owners')->fetchColumn()) {
        $password=getenv('SALON_ADMIN_PASSWORD') ?: '';
        if (strlen($password)<12 || strlen($password)>72) throw new RuntimeException('Choose a production password of 12–72 bytes.');
        $db->prepare("INSERT INTO owners(username,hash,initial_password) VALUES('admin',?,0)")->execute([password_hash($password,PASSWORD_DEFAULT)]);
    }
    if ($db->query('SELECT COUNT(*) FROM owners WHERE initial_password=1')->fetchColumn()) throw new RuntimeException('Use a dedicated production database with a production password.');
    $db->commit();
} catch(Throwable $e) {
    if(isset($db) && $db->inTransaction()) $db->rollBack();
    fwrite(STDERR,"Salon setup needs a TLS-enabled MySQL database, schema permissions, and a production password for first launch. Check the Vercel environment settings.\n");
    exit(1);
}

