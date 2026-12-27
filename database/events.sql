SET NAMES utf8mb4;
START TRANSACTION;
INSERT INTO events (title,category_id,venue_id,organizer_id,description,start_time,end_time,registration_deadline,capacity,status)
SELECT '校园乐队新年音乐会',2,1,2,'三支校园乐队轮流登台，从民谣弹唱到摇滚合奏。最后一首歌由观众现场投票选出。18:30 开始检票，入场后按分区自由选座。','2027-01-08 19:00:00','2027-01-08 21:00:00',DATE_SUB('2027-01-08 21:00:00', INTERVAL 1 DAY),240,'published'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM events WHERE title='校园乐队新年音乐会' AND start_time='2027-01-08 19:00:00')
AND NOT EXISTS (SELECT 1 FROM events WHERE venue_id=1 AND status='published' AND start_time<'2027-01-08 21:00:00' AND end_time>'2027-01-08 19:00:00')
AND EXISTS (SELECT 1 FROM venues WHERE id=1 AND capacity>=240 AND status=1)
AND EXISTS (SELECT 1 FROM categories WHERE id=2 AND status=1)
AND EXISTS (SELECT 1 FROM users WHERE id=2 AND role='organizer' AND status=1);
INSERT INTO events (title,category_id,venue_id,organizer_id,description,start_time,end_time,registration_deadline,capacity,status)
SELECT 'AI 公开课：从照片到文字',1,2,2,'用一张校园照片演示图像识别和文字生成，再一起找出模型理解错的细节。面向零基础同学，可自带一张不含个人信息的照片参与讨论。','2027-01-12 14:30:00','2027-01-12 16:00:00',DATE_SUB('2027-01-12 21:00:00', INTERVAL 1 DAY),150,'published'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM events WHERE title='AI 公开课：从照片到文字' AND start_time='2027-01-12 14:30:00')
AND NOT EXISTS (SELECT 1 FROM events WHERE venue_id=2 AND status='published' AND start_time<'2027-01-12 16:00:00' AND end_time>'2027-01-12 14:30:00')
AND EXISTS (SELECT 1 FROM venues WHERE id=2 AND capacity>=150 AND status=1)
AND EXISTS (SELECT 1 FROM categories WHERE id=1 AND status=1)
AND EXISTS (SELECT 1 FROM users WHERE id=2 AND role='organizer' AND status=1);
INSERT INTO events (title,category_id,venue_id,organizer_id,description,start_time,end_time,registration_deadline,capacity,status)
SELECT '寒假公益课堂·志愿者培训',3,4,2,'为社区小朋友设计一堂十分钟的趣味课。现场分组试讲，志愿服务队会示范如何组织课堂互动。请带好纸笔，培训结束后可登记服务意向。','2027-01-17 09:30:00','2027-01-17 11:30:00',DATE_SUB('2027-01-17 21:00:00', INTERVAL 1 DAY),60,'published'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM events WHERE title='寒假公益课堂·志愿者培训' AND start_time='2027-01-17 09:30:00')
AND NOT EXISTS (SELECT 1 FROM events WHERE venue_id=4 AND status='published' AND start_time<'2027-01-17 11:30:00' AND end_time>'2027-01-17 09:30:00')
AND EXISTS (SELECT 1 FROM venues WHERE id=4 AND capacity>=60 AND status=1)
AND EXISTS (SELECT 1 FROM categories WHERE id=3 AND status=1)
AND EXISTS (SELECT 1 FROM users WHERE id=2 AND role='organizer' AND status=1);
INSERT INTO events (title,category_id,venue_id,organizer_id,description,start_time,end_time,registration_deadline,capacity,status)
SELECT '摄影社招新·校园光影计划',4,1,2,'从构图和光线入手，跟随摄影社成员完成一次校园采风。手机也能参加，作品将在活动结束前投屏交流。请提前为设备充好电。','2027-01-23 15:00:00','2027-01-23 17:00:00',DATE_SUB('2027-01-23 21:00:00', INTERVAL 1 DAY),80,'published'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM events WHERE title='摄影社招新·校园光影计划' AND start_time='2027-01-23 15:00:00')
AND NOT EXISTS (SELECT 1 FROM events WHERE venue_id=1 AND status='published' AND start_time<'2027-01-23 17:00:00' AND end_time>'2027-01-23 15:00:00')
AND EXISTS (SELECT 1 FROM venues WHERE id=1 AND capacity>=80 AND status=1)
AND EXISTS (SELECT 1 FROM categories WHERE id=4 AND status=1)
AND EXISTS (SELECT 1 FROM users WHERE id=2 AND role='organizer' AND status=1);
INSERT INTO events (title,category_id,venue_id,organizer_id,description,start_time,end_time,registration_deadline,capacity,status)
SELECT '开学季荧光夜跑',2,3,2,'在东田径场完成热身后，按自己的节奏参加三公里趣味跑。现场提供荧光手环，全程不计名次。请穿运动鞋，提前二十分钟到场签到。','2027-02-27 19:00:00','2027-02-27 20:30:00',DATE_SUB('2027-02-27 21:00:00', INTERVAL 1 DAY),280,'published'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM events WHERE title='开学季荧光夜跑' AND start_time='2027-02-27 19:00:00')
AND NOT EXISTS (SELECT 1 FROM events WHERE venue_id=3 AND status='published' AND start_time<'2027-02-27 20:30:00' AND end_time>'2027-02-27 19:00:00')
AND EXISTS (SELECT 1 FROM venues WHERE id=3 AND capacity>=280 AND status=1)
AND EXISTS (SELECT 1 FROM categories WHERE id=2 AND status=1)
AND EXISTS (SELECT 1 FROM users WHERE id=2 AND role='organizer' AND status=1);
INSERT INTO events (title,category_id,venue_id,organizer_id,description,start_time,end_time,registration_deadline,capacity,status)
SELECT '校园创客挑战赛·产品原型工坊',5,4,2,'从宿舍报修、食堂排队等校园问题中选一个，用纸笔画出产品原型，再请同伴试用。无需编程经验，个人报名后现场组队。','2027-03-03 14:00:00','2027-03-03 16:30:00',DATE_SUB('2027-03-03 21:00:00', INTERVAL 1 DAY),48,'published'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM events WHERE title='校园创客挑战赛·产品原型工坊' AND start_time='2027-03-03 14:00:00')
AND NOT EXISTS (SELECT 1 FROM events WHERE venue_id=4 AND status='published' AND start_time<'2027-03-03 16:30:00' AND end_time>'2027-03-03 14:00:00')
AND EXISTS (SELECT 1 FROM venues WHERE id=4 AND capacity>=48 AND status=1)
AND EXISTS (SELECT 1 FROM categories WHERE id=5 AND status=1)
AND EXISTS (SELECT 1 FROM users WHERE id=2 AND role='organizer' AND status=1);
INSERT INTO events (title,category_id,venue_id,organizer_id,description,start_time,end_time,registration_deadline,capacity,status)
SELECT '图书漂流日·志愿者招募',3,2,2,'协助整理捐赠图书、登记书目、布置交换区并引导读者选书。请到图书馆报告厅集合，领取分组任务卡后前往服务点。','2027-03-06 09:00:00','2027-03-06 11:30:00',DATE_SUB('2027-03-06 21:00:00', INTERVAL 1 DAY),40,'published'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM events WHERE title='图书漂流日·志愿者招募' AND start_time='2027-03-06 09:00:00')
AND NOT EXISTS (SELECT 1 FROM events WHERE venue_id=2 AND status='published' AND start_time<'2027-03-06 11:30:00' AND end_time>'2027-03-06 09:00:00')
AND EXISTS (SELECT 1 FROM venues WHERE id=2 AND capacity>=40 AND status=1)
AND EXISTS (SELECT 1 FROM categories WHERE id=3 AND status=1)
AND EXISTS (SELECT 1 FROM users WHERE id=2 AND role='organizer' AND status=1);
INSERT INTO events (title,category_id,venue_id,organizer_id,description,start_time,end_time,registration_deadline,capacity,status)
SELECT '春日校园草地音乐节',2,3,2,'吉他社、合唱团和学生乐队共同带来春日专场。现场设有点歌和合唱环节。请从东田径场正门检票入场，散场时带走随身物品。','2027-03-13 17:30:00','2027-03-13 20:00:00',DATE_SUB('2027-03-13 21:00:00', INTERVAL 1 DAY),400,'published'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM events WHERE title='春日校园草地音乐节' AND start_time='2027-03-13 17:30:00')
AND NOT EXISTS (SELECT 1 FROM events WHERE venue_id=3 AND status='published' AND start_time<'2027-03-13 20:00:00' AND end_time>'2027-03-13 17:30:00')
AND EXISTS (SELECT 1 FROM venues WHERE id=3 AND capacity>=400 AND status=1)
AND EXISTS (SELECT 1 FROM categories WHERE id=2 AND status=1)
AND EXISTS (SELECT 1 FROM users WHERE id=2 AND role='organizer' AND status=1);
INSERT INTO events (title,category_id,venue_id,organizer_id,description,start_time,end_time,registration_deadline,capacity,status)
SELECT '科创社开放日·机器人初体验',4,4,2,'体验循迹小车的传感器调试，和队友合作完成弯道挑战。器材由社团提供，零基础也能参加。结束后可现场了解招新安排。','2027-03-20 14:30:00','2027-03-20 16:30:00',DATE_SUB('2027-03-20 21:00:00', INTERVAL 1 DAY),36,'published'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM events WHERE title='科创社开放日·机器人初体验' AND start_time='2027-03-20 14:30:00')
AND NOT EXISTS (SELECT 1 FROM events WHERE venue_id=4 AND status='published' AND start_time<'2027-03-20 16:30:00' AND end_time>'2027-03-20 14:30:00')
AND EXISTS (SELECT 1 FROM venues WHERE id=4 AND capacity>=36 AND status=1)
AND EXISTS (SELECT 1 FROM categories WHERE id=4 AND status=1)
AND EXISTS (SELECT 1 FROM users WHERE id=2 AND role='organizer' AND status=1);
INSERT INTO events (title,category_id,venue_id,organizer_id,description,start_time,end_time,registration_deadline,capacity,status)
SELECT '生成式 AI 与未来职业讲座',1,2,2,'用三个岗位案例了解 AI 如何改变学习和工作。主讲人会现场拆解一份作品集，并留出二十分钟回答同学们的选课和求职问题。','2027-04-10 14:00:00','2027-04-10 16:00:00',DATE_SUB('2027-04-10 21:00:00', INTERVAL 1 DAY),160,'published'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM events WHERE title='生成式 AI 与未来职业讲座' AND start_time='2027-04-10 14:00:00')
AND NOT EXISTS (SELECT 1 FROM events WHERE venue_id=2 AND status='published' AND start_time<'2027-04-10 16:00:00' AND end_time>'2027-04-10 14:00:00')
AND EXISTS (SELECT 1 FROM venues WHERE id=2 AND capacity>=160 AND status=1)
AND EXISTS (SELECT 1 FROM categories WHERE id=1 AND status=1)
AND EXISTS (SELECT 1 FROM users WHERE id=2 AND role='organizer' AND status=1);
INSERT INTO events (title,category_id,venue_id,organizer_id,description,start_time,end_time,registration_deadline,capacity,status)
SELECT '青年创业项目路演交流会',5,1,2,'六组学生团队展示校园创业项目，观众可以提问并投票选出最想体验的产品。活动最后安排自由交流，欢迎带着自己的想法来找队友。','2027-04-24 14:00:00','2027-04-24 17:00:00',DATE_SUB('2027-04-24 21:00:00', INTERVAL 1 DAY),180,'published'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM events WHERE title='青年创业项目路演交流会' AND start_time='2027-04-24 14:00:00')
AND NOT EXISTS (SELECT 1 FROM events WHERE venue_id=1 AND status='published' AND start_time<'2027-04-24 17:00:00' AND end_time>'2027-04-24 14:00:00')
AND EXISTS (SELECT 1 FROM venues WHERE id=1 AND capacity>=180 AND status=1)
AND EXISTS (SELECT 1 FROM categories WHERE id=5 AND status=1)
AND EXISTS (SELECT 1 FROM users WHERE id=2 AND role='organizer' AND status=1);
COMMIT;
