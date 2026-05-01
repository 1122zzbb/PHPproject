/*
 Navicat Premium Dump SQL

 Source Server         : localhost_3306_1
 Source Server Type    : MySQL
 Source Server Version : 80200 (8.2.0)
 Source Host           : localhost:3306
 Source Schema         : phpmydb

 Target Server Type    : MySQL
 Target Server Version : 80200 (8.2.0)
 File Encoding         : 65001

 Date: 26/06/2024 23:50:49
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for album
-- ----------------------------
DROP TABLE IF EXISTS `album`;
CREATE TABLE `album`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '相册ID',
  `pid` int UNSIGNED NOT NULL COMMENT '上级相册ID',
  `path` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL COMMENT '相册路径',
  `name` varchar(12) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL COMMENT '相册名',
  `cover` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL COMMENT '封面图地址',
  `total` int UNSIGNED NOT NULL COMMENT '图片数',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 10 CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of album
-- ----------------------------
INSERT INTO `album` VALUES (4, 0, '0,', '搞黄色', '2019-05/19/e9d777ad024784dfa29bfcdf277c2bc2.jpeg', 3);
INSERT INTO `album` VALUES (6, 4, '0,4,', '的', '2019-05/20/4bd806ee8733e8ef192a5845f65fe94e.JPG', 0);
INSERT INTO `album` VALUES (7, 4, '0,4,', '沙雕', '2019-05/19/704673dde699a6b7ff27079b39130676.jpg', 1);
INSERT INTO `album` VALUES (9, 0, '0,', '测试', '2019-05/26/a1101020fb5c1d380f6f12471c3b2b7c.jpg', 1);

-- ----------------------------
-- Table structure for albumme
-- ----------------------------
DROP TABLE IF EXISTS `albumme`;
CREATE TABLE `albumme`  (
  `picid` int NOT NULL AUTO_INCREMENT,
  `picurl` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `time` datetime NULL DEFAULT NULL,
  `picnameid` int NULL DEFAULT NULL,
  `picp` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL,
  PRIMARY KEY (`picid`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 20 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of albumme
-- ----------------------------
INSERT INTO `albumme` VALUES (13, 'f9e2b0dd15ce57724a00b8f88b9af498.png', 'ㅤ零陵', '2024-06-26 18:47:40', NULL, '你怎么知道我去');
INSERT INTO `albumme` VALUES (14, '318427a3cb0efb77f6127dad9d022a3d.png', 'jdd', '2024-06-26 18:52:39', NULL, 'dsss');
INSERT INTO `albumme` VALUES (15, 'a.jpg', '薛之谦', '2024-06-26 18:52:45', NULL, '你怎么知道我去看了xzq');
INSERT INTO `albumme` VALUES (19, '3ec3582ad0dd727ce173fe973b385f32.png', 'ㅤ零陵', '2024-06-26 19:37:32', NULL, '你怎么知道我去看了xzq');

-- ----------------------------
-- Table structure for picture
-- ----------------------------
DROP TABLE IF EXISTS `picture`;
CREATE TABLE `picture`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '图片ID',
  `pid` int UNSIGNED NOT NULL COMMENT '所属相册ID',
  `name` varchar(80) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL COMMENT '图片名',
  `save` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL COMMENT '保存地址',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 60 CHARACTER SET = utf8mb3 COLLATE = utf8mb3_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of picture
-- ----------------------------

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES ('');
INSERT INTO `users` VALUES ('13025984306');
INSERT INTO `users` VALUES ('13025984306');
INSERT INTO `users` VALUES ('13025984306');
INSERT INTO `users` VALUES ('13025948039');

SET FOREIGN_KEY_CHECKS = 1;
