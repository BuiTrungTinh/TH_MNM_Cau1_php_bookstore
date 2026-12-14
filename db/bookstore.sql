/*
Navicat MySQL Data Transfer
Database: bookstore (fixed for MySQL 5.7 / 8.0 / InfinityFree phpMyAdmin)
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for admin
-- ----------------------------
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `username` varchar(30) NOT NULL,
  `password` varchar(32) DEFAULT NULL,
  `name` varchar(100) CHARACTER SET utf8 NOT NULL,
  `email` varchar(60) DEFAULT NULL,
  `phone` varchar(12) DEFAULT NULL,
  PRIMARY KEY (`username`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO `admin` VALUES ('abcd', '81dc9bdb52d04dc20036dbd8313ed055', 'Nguyễn văn A', null, null);
INSERT INTO `admin` VALUES ('hung', 'e10adc3949ba59abbe56e057f20f883e', 'Lên Văn An', null, null);
INSERT INTO `admin` VALUES ('admin', '21232f297a57a5a743894a0e4a801fc3', 'Trần Văn Hùng', null, null);

-- ----------------------------
-- Table structure for category
-- ----------------------------
DROP TABLE IF EXISTS `category`;
CREATE TABLE `category` (
  `cat_id` varchar(5) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `cat_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`cat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `category` VALUES ('gk', 'Giáo Khoa');
INSERT INTO `category` VALUES ('khkt', 'Ky Thuat');
INSERT INTO `category` VALUES ('kt', 'Kinh Tế');
INSERT INTO `category` VALUES ('Ls', 'Lịch sử ');
INSERT INTO `category` VALUES ('nn', 'Ngoại Ngữ');
INSERT INTO `category` VALUES ('pl', 'Pháp Luật');
INSERT INTO `category` VALUES ('td', 'Từ Điển');
INSERT INTO `category` VALUES ('test', 'Loai Moi');
INSERT INTO `category` VALUES ('th', 'Tin Học');
INSERT INTO `category` VALUES ('tt', 'The Thao Du Lich');
INSERT INTO `category` VALUES ('vh', 'Văn Học');
INSERT INTO `category` VALUES ('vhxh', 'Van Hoa xa Hoi');

-- ----------------------------
-- Table structure for publisher
-- ----------------------------
DROP TABLE IF EXISTS `publisher`;
CREATE TABLE `publisher` (
  `pub_id` varchar(5) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `pub_name` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`pub_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `publisher` VALUES ('gd', 'Giáo dục');
INSERT INTO `publisher` VALUES ('hcm', 'Tổng Hợp Hồ Chí Minh');
INSERT INTO `publisher` VALUES ('hnv', 'Hội Nhà Văn');
INSERT INTO `publisher` VALUES ('pn', 'Phụ Nữ');
INSERT INTO `publisher` VALUES ('tn', 'Thanh Niên');
INSERT INTO `publisher` VALUES ('vh', 'Văn Học');
INSERT INTO `publisher` VALUES ('vhtt', 'Văn Hóa Thông Tin');

-- ----------------------------
-- Table structure for book
-- ----------------------------
DROP TABLE IF EXISTS `book`;
CREATE TABLE `book` (
  `book_id` varchar(15) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `book_name` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `price` int(10) NOT NULL,
  `img` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `pub_id` varchar(5) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `cat_id` varchar(5) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`book_id`),
  KEY `manxb` (`pub_id`,`cat_id`),
  KEY `maloai` (`cat_id`),
  CONSTRAINT `book_ibfk_1` FOREIGN KEY (`pub_id`) REFERENCES `publisher` (`pub_id`) ON UPDATE CASCADE,
  CONSTRAINT `book_ibfk_2` FOREIGN KEY (`cat_id`) REFERENCES `category` (`cat_id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `book` VALUES ('td01', 'Từ Điển mẫu câu tiếng Nhật', 'Tập hợp tất cả các mẫu câu tiếng Nhật. Phong phú, đầu đủ nhất. ', '450000', 'td01.jpg', 'gd', 'td');
INSERT INTO `book` VALUES ('td02', 'Từ Điển Kinh Doanh Và Tiếp Thị Hiện Đại', 'Quyển sách “Từ điển Kinh doanh – Tiếp thị Hiện đại” (Modern Business & Marketing Dictionary) của tác giả Cung Kim Tiến (Bút danh Anh Tuấn) trình bày các thuật ngữ đang sử dụng thịnh hành trong giao dịch kinh doanh và tiếp thị trong nước và quốc tế.', '195000', 'td02.gif', 'vhtt', 'td');
INSERT INTO `book` VALUES ('td03', 'Đại Từ Điển Tiếng Việt (Bản mới 2010)', 'Từ lâu chúng ta đã có nhiều công trình nghiên cứu về kho tàng tiếng Việt, thế nhưng “Đại từ điển tiếng Việt” (NXB Đại học Quốc gia TPHCM - Nguyễn Như Ý chủ biên) vừa ra mắt bạn đọc là công trình đầy đặn và đồ sộ nhất.', '450000', 'td03.jpg', 'hcm', 'td');
INSERT INTO `book` VALUES ('td04', 'từ điển y học sức khỏe bệnh lý Anh Anh Việt', 'Từ điển y học - sức khỏe bệnh lý Anh Anh Việt này được biên soạn để đáp ứng nhu cầu tìm hiểu, tra cứu và dịch thuật các tư liệu y khoa bằng tiếng anh.', '380000', 'td04.jpg', 'tn', 'td');
INSERT INTO `book` VALUES ('td05', 'Từ Điển Anh Việt - 75000 Từ', 'Từ điển mới ...', '50000', 'td05.jpg', 'hcm', 'td');
INSERT INTO `book` VALUES ('td06', 'Từ điển địa danh hành chính Nam Bộ', 'Từ điển địa danh hành chính Nam Bộ do tác giả Nguyễn Đình Tư biên soạn hết sức công phu, tổng hợp được nhiều tư liệu quý.', '265000', 'td06.jpg', 'hcm', 'td');
INSERT INTO `book` VALUES ('th01', '100 thủ thuật với Excel 2010', '100 thủ thuật ứng với 100 bài tập thực hành được hướng dẫn, giải thích theo bố cục chặt chẽ, cách trình bày rõ ràng, dễ sử dụng.', '54000', 'th01.gif', 'hcm', 'th');
INSERT INTO `book` VALUES ('th02', 'Lập trình web bằng PHP 5.3 và cơ sở dữ liệu', 'Tập 2 của cuốn sách Lập trình Web bằng PHP 5.3 và cơ sở dữ liệu MySQL 5.1 bao gồm 10 chương về Session, Cookie, giỏ hàng trực tuyến, tìm kiếm và phân trang.', '76000', 'th02.jpg', 'hcm', 'th');
INSERT INTO `book` VALUES ('th03', 'Lập trình web bằng PHP 5.3 và cơ sở dữ liệu MySQL 5.1 (Tập 1)', 'Tập 1 của cuốn sách Lập trình Web bằng PHP 5.3 và cơ sở dữ liệu MySQL 5.1 bao gồm 7 chương và ứng dụng đính kèm.', '76000', 'th03.jpg', 'hcm', 'th');
INSERT INTO `book` VALUES ('th04', 'Làm Quen Với Internet', 'Mỗi bài học trong cuốn sách là một bài thực hành, được thực hiện qua từng bước cơ bản với hình ảnh minh họa trực quan.', '31000', 'th04.jpg', 'hcm', 'th');
INSERT INTO `book` VALUES ('th05', 'Từng Bước Làm Quen Với Máy Tính', 'Bài 1: Máy tính điện tử và hệ điều hành; Bài 2: Windows; Bài 3: Desktop; Bài 4: Tệp tin và thư mục.', '31000', 'th05.jpg', 'vhtt', 'th');
INSERT INTO `book` VALUES ('th06', 'Quản Trị Windows Server 2008 - Tập 2', 'Kế thừa những ưu điểm vượt trội của Windows Server 2003, Windows Server 2008 mang đến sự nhanh chóng trong cài đặt và quản trị hệ thống.', '62000', 'th06.jpg', 'hcm', 'th');
INSERT INTO `book` VALUES ('th07', 'Kỹ Thuật Lập Trình C - Cơ Sở Và Nâng Cao', 'Cuốn sách gồm 18 chương từ cơ bản đến nâng cao về lập trình C: biến, mảng, con trỏ, cấu trúc, tệp tin, đồ họa.', '72000', 'th07.jpg', 'tn', 'th');
INSERT INTO `book` VALUES ('th08', 'Giáo Trình Học Nhanh SQL Server 2008 - Tập 2', 'Bộ sách Giáo trình học nhanh SQL Server 2008 biên soạn cho lập trình viên và quản trị cơ sở dữ liệu.', '81000', 'th08.jpg', 'hcm', 'th');
INSERT INTO `book` VALUES ('th09', '160 Vấn Đề Cần Nên Biết Khi Sử Dụng Đồ Họa Máy Vi Tính', 'Tổng hợp 160 vấn đề thiết yếu khi làm việc với Photoshop, CorelDRAW và Illustrator.', '85000', 'th09.jpg', 'tn', 'th');
INSERT INTO `book` VALUES ('th10', 'Giáo Trình Học Nhanh SQL Server 2008 - Tập 1', 'Bộ sách Giáo trình học nhanh SQL Server 2008 tập trung trình bày những tính năng chính của SQL Server 2008.', '69000', 'th10.jpg', 'tn', 'th');
INSERT INTO `book` VALUES ('th11', 'Microsoft Word 2007 - Căn Bản Và Thủ Thuật', 'Trình bày tóm tắt lý thuyết căn bản về soạn thảo, chỉnh sửa, định dạng văn bản và các thủ thuật văn phòng.', '69000', 'th11.jpg', 'gd', 'th');
INSERT INTO `book` VALUES ('th12', 'Kế Toán Doanh Nghiệp Với ACCESS', 'Sách mới...', '76000', 'th12.jpg', 'gd', 'th');
INSERT INTO `book` VALUES ('th13', 'Giáo Trình C++ & Lập Trình Hướng Đối Tượng', 'Cuốn sách gồm 12 chương và 7 phụ lục về lập trình hướng đối tượng với C++.', '78000', 'th13.gif', 'gd', 'th');
INSERT INTO `book` VALUES ('th14', 'Các Thủ Thuật Trong HTML Và Thiết Kế Web', 'Cung cấp các thủ thuật thực hành giúp cải thiện và xây dựng website sinh động.', '89000', 'th14.jpg', 'gd', 'th');
INSERT INTO `book` VALUES ('th15', 'Tạo Website Hấp Dẫn Với HTML, XHTML Và CSS', 'Khám phá XHTML, CSS, JavaScript để xây dựng website hiện đại.', '79000', 'th15.jpg', 'gd', 'th');
INSERT INTO `book` VALUES ('th16', 'Tuyển Tập Thủ Thuật Javascript - Tập 1', 'Tuyển tập giải pháp cho các vấn đề phổ biến nhất trong JavaScript.', '66000', 'th16.jpg', 'gd', 'th');
INSERT INTO `book` VALUES ('th17', 'Thiết Kế Web Với CSS', 'Cung cấp kiến thức thiết kế bố cục trang web hoàn toàn bằng CSS.', '82000', 'th17.jpg', 'gd', 'th');
INSERT INTO `book` VALUES ('th18', 'Thiết Kế Web Với JavaScript Và Dom', 'Giới thiệu lập trình JavaScript và thao tác DOM cho thiết kế Web.', '79000', 'th18.jpg', 'gd', 'th');
INSERT INTO `book` VALUES ('th88', 'sach giao khoa lop 10', '?', '30000', 'th18.jpg', 'gd', 'gk');

-- ----------------------------
-- Table structure for news
-- ----------------------------
DROP TABLE IF EXISTS `news`;
CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) CHARACTER SET utf8 NOT NULL COMMENT 'tiêu đề',
  `img` varchar(50) DEFAULT NULL COMMENT 'path file hình',
  `short_content` varchar(255) CHARACTER SET utf8 NOT NULL COMMENT 'Nội dung ngắn',
  `content` text CHARACTER SET utf8 NOT NULL COMMENT 'Nội dung',
  `hot` int(1) NOT NULL DEFAULT '0' COMMENT 'tin hot=1, thường: != 1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

INSERT INTO `news` VALUES ('1', 'qqq', 'q', 'q', 'q', '0');
INSERT INTO `news` VALUES ('2', 'ww', 'w', 'w', 'w', '1');
INSERT INTO `news` VALUES ('3', 'ee', 'e', 'e', 'e', '1');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `email` varchar(50) NOT NULL DEFAULT '',
  `password` varchar(32) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `address` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `phone` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `users` VALUES ('abcd@yahoo.com', 'e10adc3949ba59abbe56e057f20f883e', 'Nguyễn Minh Triết', 'Q1', '99999999');
INSERT INTO `users` VALUES ('hung.stu@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Đại Ca - Trần văn Hùng', 'Quận 3', '090090999');

-- ----------------------------
-- Table structure for order (fixed order_date default for MySQL 5.7/8.0)
-- ----------------------------
DROP TABLE IF EXISTS `order`;
CREATE TABLE `order` (
  `order_id` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL DEFAULT '',
  `order_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `consignee_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `consignee_add` varchar(80) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `consignee_phone` varchar(12) NOT NULL DEFAULT '',
  `status` int(1) NOT NULL DEFAULT '0' COMMENT 'Trạng thái:0-3',
  PRIMARY KEY (`order_id`),
  KEY `email` (`email`),
  CONSTRAINT `order_ibfk_1` FOREIGN KEY (`email`) REFERENCES `users` (`email`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Table structure for order_detail
-- ----------------------------
DROP TABLE IF EXISTS `order_detail`;
CREATE TABLE `order_detail` (
  `order_id` varchar(100) NOT NULL,
  `book_id` varchar(15) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `quantity` tinyint(3) unsigned NOT NULL DEFAULT '0',
  `price` float NOT NULL DEFAULT '0',
  PRIMARY KEY (`order_id`,`book_id`),
  KEY `masach` (`book_id`),
  CONSTRAINT `order_detail_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order` (`order_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_detail_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `book` (`book_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

SET FOREIGN_KEY_CHECKS=1;
