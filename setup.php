<?php
require_once __DIR__.'/includes/functions.php';
$message='';$error='';
try {
 $pdo=new PDO('mysql:host='.DB_HOST.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $sql=file_get_contents(__DIR__.'/database.sql');
 $pdo->exec($sql);
 // Replace the placeholder admin hash with a valid hash for the documented demo password.
 $q=$pdo->prepare("UPDATE ucms.users SET password_hash=? WHERE email='admin@ucms.local'");
 $q->execute([password_hash('Admin@123',PASSWORD_DEFAULT)]);
 $pdo->exec("INSERT INTO ucms.clubs(name,category,description,tagline,emoji,contact_email,created_by,status) VALUES
 ('Programming & Coding Club','Technology','A welcoming space for students who love programming, problem-solving, hackathons and building useful software together.','Learn by building. Grow by sharing.','💻','coding@university.edu',1,'ACTIVE'),
 ('Robotics & Innovation Club','Technology','Explore robotics, embedded systems, automation and practical engineering through workshops and team projects.','Imagine it. Prototype it.','🤖','robotics@university.edu',1,'ACTIVE'),
 ('Cultural & Performing Arts Club','Arts & Culture','Celebrate creativity through music, theatre, photography, literature, dance and cultural events.','Make room for creativity.','🎭','culture@university.edu',1,'ACTIVE'),
 ('Environment & Sustainability Club','Community','Take action on sustainability, campus cleanliness, biodiversity and environmental awareness.','Small actions, lasting impact.','🌱','green@university.edu',1,'ACTIVE'),
 ('Business & Entrepreneurship Society','Business','Connect ambitious students through entrepreneurship sessions, case competitions, mentorship and startup ideas.','Turn ideas into impact.','🚀','business@university.edu',1,'ACTIVE'),
 ('Debate & Public Speaking Society','Academic','Build confidence and critical thinking through debate practice, public speaking, discussion and competitions.','Speak clearly. Think deeply.','🎤','debate@university.edu',1,'ACTIVE')");
 $pdo->exec("INSERT INTO ucms.club_staff(club_id,user_id,role,status) SELECT id,1,'EXECUTIVE','ACTIVE' FROM ucms.clubs");
 $pdo->exec("INSERT INTO ucms.events(club_id,title,description,starts_at,ends_at,registration_deadline,location,participant_limit,created_by,status) VALUES
 (1,'Campus Code Sprint','A friendly team-based coding sprint for students to solve programming challenges and collaborate on ideas.',DATE_ADD(NOW(),INTERVAL 10 DAY),DATE_ADD(NOW(),INTERVAL 10 DAY)+INTERVAL 3 HOUR,DATE_ADD(NOW(),INTERVAL 8 DAY),'Computer Lab 2',80,1,'PUBLISHED'),
 (2,'Robotics Starter Workshop','A hands-on introduction to sensors, microcontrollers and building your first small robot.',DATE_ADD(NOW(),INTERVAL 15 DAY),DATE_ADD(NOW(),INTERVAL 15 DAY)+INTERVAL 2 HOUR,DATE_ADD(NOW(),INTERVAL 13 DAY),'Engineering Lab',45,1,'PUBLISHED'),
 (4,'Green Campus Action Day','Join student volunteers for a campus clean-up and practical sustainability activities.',DATE_ADD(NOW(),INTERVAL 20 DAY),DATE_ADD(NOW(),INTERVAL 20 DAY)+INTERVAL 4 HOUR,DATE_ADD(NOW(),INTERVAL 18 DAY),'Main Campus',100,1,'PUBLISHED')");
 $pdo->exec("INSERT INTO ucms.announcements(club_id,title,message,created_by,status,published_at) VALUES
 (1,'Welcome to the new semester','Welcome to all new and returning members! Follow this page for coding sessions, workshops and upcoming competitions.',1,'PUBLISHED',NOW()),
 (2,'Project teams forming soon','We will soon open sign-ups for robotics project teams. Explore the club and request membership to receive updates.',1,'PUBLISHED',NOW())");
 $message='Installation completed successfully. Demo admin: admin@ucms.local / Admin@123. For security, delete setup.php now.';
} catch(Throwable $e) { $error=$e->getMessage(); }
$pageTitle='UCMS setup';
require __DIR__.'/includes/header.php';
?>
<div class="auth-card setup-card"><span class="eyebrow">INSTALLATION WIZARD</span><h1>UCMS database setup</h1><?php if($message):?><div class="alert success"><?=e($message)?></div><a class="btn btn-primary btn-full" href="login.php">Go to login →</a><?php else:?><p>This creates the UCMS database, tables, demo administrator, sample clubs and upcoming events. Existing tables with the same names will be reset.</p><?php if($error):?><div class="alert danger"><?=e($error)?></div><?php endif;?><form method="post"><button class="btn btn-primary btn-full">Create database and demo data</button></form><p class="tiny muted">Make sure Apache and MySQL are running in XAMPP. Database credentials are configured in config.php.</p><?php endif;?></div>
<?php require __DIR__.'/includes/footer.php';?>