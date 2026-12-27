SET NAMES utf8mb4;
USE campus_ticketing;

INSERT INTO users (id, username, password_hash, real_name, student_no, phone, email, role, status, created_at) VALUES
(1, 'admin', '{{admin}}', '演示管理员', NULL, NULL, NULL, 'admin', 1, NOW()),
(2, 'organizer', '{{organizer}}', '演示主办方', NULL, NULL, NULL, 'organizer', 1, NOW()),
(3, 'student', '{{student}}', '示例学生甲', 'DEMO003', NULL, NULL, 'student', 1, NOW()),
(4, 'student2', '{{student2}}', '示例学生乙', 'DEMO004', NULL, NULL, 'student', 1, NOW());

INSERT INTO categories (id, name, color, sort_order, status) VALUES
(1, '学术讲座', '#3559e6', 10, 1),
(2, '文体活动', '#d97706', 20, 1),
(3, '志愿服务', '#0f9f6e', 30, 1),
(4, '社团招新', '#7c3aed', 40, 1),
(5, '创新创业', '#db2777', 50, 1);

INSERT INTO venues (id, name, address, capacity, status) VALUES
(1, '大学生活动中心', '综合楼一层东侧', 300, 1),
(2, '图书馆报告厅', '图书馆三层', 180, 1),
(3, '东田径场', '学校东区', 500, 1),
(4, '教学楼 A101', '教学楼 A 区一层', 120, 1);

INSERT INTO events
(id, title, category_id, venue_id, organizer_id, description, poster, poster_thumb, start_time, end_time, registration_deadline, capacity, status, view_count, created_at) VALUES
(1, '校园十佳歌手大赛·总决赛', 2, 1, 2,
 '经过海选与复赛，十二位校园歌手将在总决赛舞台同台竞技。现场设置大众评审席与互动抽奖环节，欢迎同学们到场为喜欢的选手加油。请提前 20 分钟入场，凭电子票号签到。',
 NULL, NULL, '2026-12-15 19:00:00', '2026-12-15 21:30:00', '2026-12-14 23:59:00', 200, 'published', 128, NOW()),
(2, '人工智能与大学生活主题讲座', 1, 2, 2,
 '本讲座围绕人工智能在学习、科研与校园生活中的应用展开，介绍常见工具的使用边界、隐私保护与学术诚信问题。适合各专业同学参加，现场设有提问交流环节。',
 NULL, NULL, '2026-12-18 14:30:00', '2026-12-18 16:30:00', '2026-12-17 18:00:00', 120, 'published', 86, NOW()),
(3, '校园冬季荧光夜跑', 2, 3, 2,
 '以“跑出热爱，点亮冬夜”为主题，组织 3 公里校园荧光夜跑。活动提供荧光手环与打卡点补给，完成全程可获得纪念徽章。请穿着适合运动的服装与鞋袜。',
 NULL, NULL, '2026-12-20 19:00:00', '2026-12-20 20:30:00', '2026-12-19 12:00:00', 150, 'published', 64, NOW()),
(4, '青年志愿服务项目双选会', 3, 1, 2,
 '校青年志愿者协会联合多个公益组织举办志愿服务项目双选会，现场介绍支教、社区服务、大型赛会等志愿项目，学生可现场咨询并报名。',
 NULL, NULL, '2026-12-25 18:30:00', '2026-12-25 20:30:00', '2026-12-23 23:59:00', 300, 'published', 42, NOW()),
(5, '大学生创新创业训练营', 5, 4, 2,
 '面向有创业意向的同学，邀请校内外导师围绕项目选题、商业计划书、路演表达进行专题辅导。训练营结束后可提交项目立项申请。',
 NULL, NULL, '2027-01-05 15:00:00', '2027-01-05 17:30:00', '2027-01-03 18:00:00', 100, 'published', 31, NOW()),
(6, '摄影协会冬季作品展', 4, 2, 2,
 '摄影协会年度作品展，展出校园风光、人物纪实与创意摄影作品。开幕式现场有作品分享与投票环节。',
 NULL, NULL, '2026-12-22 19:00:00', '2026-12-22 21:00:00', '2026-12-21 20:00:00', 100, 'pending', 8, NOW()),
(7, '校园辩论赛半决赛', 2, 4, 2,
 '校园辩论赛半决赛，四支队伍围绕校园热点议题展开辩论。活动面向全校学生开放报名观摩。',
 NULL, NULL, '2026-12-28 14:00:00', '2026-12-28 17:00:00', '2026-12-26 18:00:00', 120, 'draft', 3, NOW()),
(8, '防诈骗安全知识进校园', 1, 2, 2,
 '保卫处联合属地派出所开展防诈骗安全知识讲座，介绍常见电信网络诈骗手法与应对方式，现场可咨询安全问题。',
 NULL, NULL, '2026-12-10 19:00:00', '2026-12-10 20:30:00', '2026-12-09 18:00:00', 150, 'closed', 210, NOW());

INSERT INTO registrations (id, event_id, user_id, ticket_code, status, registered_at, checked_in_at, checked_in_by) VALUES
(1, 1, 3, 'T20261211A1B2C3D4', 'registered', '2026-12-11 09:10:00', NULL, NULL),
(2, 1, 4, 'T20261211E5F6G7H8', 'registered', '2026-12-11 10:20:00', NULL, NULL),
(3, 2, 4, 'T20261211N4P5Q6R7', 'registered', '2026-12-11 11:05:00', NULL, NULL),
(4, 8, 3, 'T20261210J9K1L2M3', 'checked_in', '2026-12-09 15:30:00', '2026-12-10 18:52:00', 2);

INSERT INTO feedbacks (id, event_id, user_id, rating, content, created_at) VALUES
(1, 8, 3, 5, '讲座内容很实用，案例贴近校园生活，希望以后多举办类似活动。', '2026-12-10 21:00:00');

INSERT INTO announcements (id, title, content, admin_id, status, created_at) VALUES
(1, '关于校园活动电子票使用的说明', '本学期起，校园活动统一使用电子票。报名成功后可在“我的电子票”中查看票号与条形码，现场由工作人员核验签到。请同学们妥善保管票号，不要转发给他人。', 1, 1, '2026-12-08 10:00:00'),
(2, '冬季校园活动安全提示', '近期气温较低，请参加室外活动的同学注意保暖与热身；参加室内活动时请遵守场地秩序，提前到场，听从工作人员安排。', 1, 1, '2026-12-10 16:30:00');

INSERT INTO audit_logs (user_id, action, target_type, target_id, detail, ip, user_agent, created_at) VALUES
(1, 'system.seed', 'system', NULL, '初始化演示数据', '127.0.0.1', 'seed-script', NOW());
