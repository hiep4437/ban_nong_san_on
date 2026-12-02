<?php
/**
 * Idempotent seed helper for the 14-table Oracle agricultural marketplace schema.
 * Seeds demo accounts, categories, certified farm suppliers, products, images,
 * harvest batches (LO_HANG), addresses, and sample reviews only when tables are empty.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function ensure_seeded_database(): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    $pdo = db();
    $catCount = (int)$pdo->query('SELECT COUNT(*) FROM DANH_MUC')->fetchColumn();
    $prodCount = (int)$pdo->query('SELECT COUNT(*) FROM SAN_PHAM')->fetchColumn();
    if ($catCount > 0 && $prodCount > 0) {
        return;
    }

    db_transaction(function (PDO $pdo): void {
        // Double check inside transaction
        if ((int)$pdo->query('SELECT COUNT(*) FROM SAN_PHAM')->fetchColumn() > 0) {
            return;
        }

        // 1. Users (1 Admin, 2 Suppliers, 1 Customer)
        $userIds = [];
        $users = [
            [
                'ho_ten' => 'Quản trị Nông Sản Xanh',
                'email' => 'admin@nongsanxanh.vn',
                'sdt' => '0901000111',
                'pass' => 'Admin@123',
                'vai_tro' => 'QUAN_TRI',
            ],
            [
                'ho_ten' => 'Nguyễn Văn Minh (HTX Đà Lạt)',
                'email' => 'dalatfarm@nongsanxanh.vn',
                'sdt' => '0912345678',
                'pass' => 'Farm@123',
                'vai_tro' => 'NHA_CUNG_CAP',
            ],
            [
                'ho_ten' => 'Trần Thị Lan (Vườn Tây Nguyên)',
                'email' => 'taynguyen@nongsanxanh.vn',
                'sdt' => '0987654321',
                'pass' => 'Farm@123',
                'vai_tro' => 'NHA_CUNG_CAP',
            ],
            [
                'ho_ten' => 'Lê Hoàng Nam',
                'email' => 'khachhang@nongsanxanh.vn',
                'sdt' => '0909888777',
                'pass' => 'Khach@123',
                'vai_tro' => 'KHACH_HANG',
            ],
        ];

        $findUser = $pdo->prepare('SELECT ID FROM NGUOI_DUNG WHERE EMAIL = :email');
        $insUser = $pdo->prepare(
            "INSERT INTO NGUOI_DUNG (HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI)
             VALUES (:ho_ten, :email, :sdt, :hash, :vai_tro, 'HOAT_DONG')"
        );

        foreach ($users as $u) {
            $findUser->execute([':email' => $u['email']]);
            $existingId = $findUser->fetchColumn();
            if ($existingId) {
                $userIds[$u['email']] = (int)$existingId;
            } else {
                $insUser->execute([
                    ':ho_ten' => $u['ho_ten'],
                    ':email' => $u['email'],
                    ':sdt' => $u['sdt'],
                    ':hash' => password_hash($u['pass'], PASSWORD_DEFAULT),
                    ':vai_tro' => $u['vai_tro'],
                ]);
                $userIds[$u['email']] = db_last_insert_id($pdo, 'NGUOI_DUNG');
            }
        }

        // Default address for demo customer
        $customerId = $userIds['khachhang@nongsanxanh.vn'];
        $addrCountStmt = $pdo->prepare('SELECT COUNT(*) FROM DIA_CHI WHERE NGUOI_DUNG_ID = :uid');
        $addrCountStmt->execute([':uid' => $customerId]);
        if ((int)$addrCountStmt->fetchColumn() === 0) {
            $pdo->prepare(
                "INSERT INTO DIA_CHI (NGUOI_DUNG_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI, TINH_THANH, QUAN_HUYEN, PHUONG_XA, DIA_CHI_CHI_TIET, MAC_DINH)
                 VALUES (:uid, :ten, :sdt, :tinh, :quan, :phuong, :chitiet, 'Y')"
            )->execute([
                ':uid' => $customerId,
                ':ten' => 'Lê Hoàng Nam',
                ':sdt' => '0909888777',
                ':tinh' => 'TP. Hồ Chí Minh',
                ':quan' => 'Quận 3',
                ':phuong' => 'Phường Võ Thị Sáu',
                ':chitiet' => '128 Nguyễn Đình Chiểu',
            ]);
        }

        // 2. Suppliers (NHA_CUNG_CAP)
        $supIds = [];
        if ((int)$pdo->query('SELECT COUNT(*) FROM NHA_CUNG_CAP')->fetchColumn() === 0) {
            $suppliers = [
                [
                    'key' => 'dalat',
                    'uid' => $userIds['dalatfarm@nongsanxanh.vn'],
                    'ten' => 'HTX Nông Nghiệp Sạch Đà Lạt',
                    'sdt' => '02633888999',
                    'diachi' => 'Phường 7, TP. Đà Lạt, Lâm Đồng',
                    'mota' => 'Canh tác rau củ quả ôn đới nhà kính đạt chuẩn VietGAP & hữu cơ.',
                    'chungnhan' => 'VietGAP, OCOP 4 sao',
                ],
                [
                    'key' => 'taynguyen',
                    'uid' => $userIds['taynguyen@nongsanxanh.vn'],
                    'ten' => 'Trang Trại Bơ & Mật Ong Tây Nguyên',
                    'sdt' => '02623777666',
                    'diachi' => 'Cư M’gar, Đắk Lắk',
                    'mota' => 'Chuyên trái cây đặc sản đất đỏ bazan và mật ong hoa cà phê nguyên chất.',
                    'chungnhan' => 'GlobalGAP, Hữu cơ PGS',
                ],
                [
                    'key' => 'mientay',
                    'uid' => null,
                    'ten' => 'Hợp Tác Xã Lúa Tôm & Trái Cây Miền Tây',
                    'sdt' => '02923666555',
                    'diachi' => 'Cái Bè, Tiền Giang',
                    'mota' => 'Cung cấp gạo ST25 lúa tôm, xoài cát Hòa Lộc và bưởi da xanh chuẩn xuất khẩu.',
                    'chungnhan' => 'VietGAP, Chỉ dẫn địa lý',
                ],
            ];
            $insSup = $pdo->prepare(
                "INSERT INTO NHA_CUNG_CAP (NGUOI_DUNG_ID, TEN, SO_DIEN_THOAI, DIA_CHI, MO_TA, CHUNG_NHAN, TRANG_THAI)
                 VALUES (:uid, :ten, :sdt, :diachi, :mota, :chungnhan, 'HOAT_DONG')"
            );
            foreach ($suppliers as $s) {
                $insSup->execute([
                    ':uid' => $s['uid'],
                    ':ten' => $s['ten'],
                    ':sdt' => $s['sdt'],
                    ':diachi' => $s['diachi'],
                    ':mota' => $s['mota'],
                    ':chungnhan' => $s['chungnhan'],
                ]);
                $supIds[$s['key']] = db_last_insert_id($pdo, 'NHA_CUNG_CAP');
            }
        } else {
            $rows = $pdo->query('SELECT ID FROM NHA_CUNG_CAP ORDER BY ID')->fetchAll();
            $supIds['dalat'] = (int)$rows[0]['ID'];
            $supIds['taynguyen'] = (int)($rows[1]['ID'] ?? $rows[0]['ID']);
            $supIds['mientay'] = (int)($rows[2]['ID'] ?? $rows[0]['ID']);
        }

        // 3. Categories (DANH_MUC)
        $catIds = [];
        if ((int)$pdo->query('SELECT COUNT(*) FROM DANH_MUC')->fetchColumn() === 0) {
            $categories = [
                ['key' => 'raucu', 'ten' => 'Rau củ hữu cơ', 'mota' => 'Rau xanh, củ quả thu hoạch trong ngày đạt chuẩn VietGAP & hữu cơ'],
                ['key' => 'traicay', 'ten' => 'Trái cây tươi', 'mota' => 'Trái cây chín cây tự nhiên từ Đà Lạt, Tây Nguyên và ĐBSCL'],
                ['key' => 'gaongucoc', 'ten' => 'Gạo & Ngũ cốc', 'mota' => 'Gạo đặc sản ST25, đậu hạt dinh dưỡng canh tác bền vững'],
                ['key' => 'dacsan', 'ten' => 'Đặc sản & Mật ong', 'mota' => 'Mật ong hoa rừng, trà thảo mộc, nông sản chế biến truyền thống'],
                ['key' => 'giavi', 'ten' => 'Gia vị & Thảo mộc', 'mota' => 'Tỏi, hành, gừng, nghệ và rau thơm canh tác tự nhiên'],
            ];
            $insCat = $pdo->prepare('INSERT INTO DANH_MUC (DANH_MUC_CHA_ID, TEN, MO_TA) VALUES (NULL, :ten, :mota)');
            foreach ($categories as $c) {
                $insCat->execute([':ten' => $c['ten'], ':mota' => $c['mota']]);
                $catIds[$c['key']] = db_last_insert_id($pdo, 'DANH_MUC');
            }
        } else {
            foreach ($pdo->query('SELECT ID, TEN FROM DANH_MUC ORDER BY ID')->fetchAll() as $idx => $r) {
                $catIds[(string)$idx] = (int)$r['ID'];
            }
        }

        // 4. Products + Images + Harvest Batches (LO_HANG)
        $products = [
            [
                'cat' => 'traicay',
                'sup' => 'dalat',
                'ten' => 'Dâu tây Đà Lạt giống Nhật',
                'mota' => 'Dâu tây chín mọng trồng giá thể sạch trong nhà kính Đà Lạt, vị ngọt thanh và hương thơm tự nhiên, thu hái sáng sớm giao ngay trong ngày.',
                'don_vi' => 'hộp 500g',
                'gia' => 89000,
                'img' => 'https://images.unsplash.com/photo-1464965911861-746a04b4bca6?auto=format&fit=crop&w=900&q=85',
                'ma_lo' => 'LO-DT-261201',
                'noi_trong' => 'Phường 7, Đà Lạt, Lâm Đồng',
                'thu_hoach' => '2026-12-01',
                'het_han' => '2026-12-07',
                'sl_nhap' => 45,
                'sl_con' => 35,
                'gia_von' => 62000,
            ],
            [
                'cat' => 'raucu',
                'sup' => 'dalat',
                'ten' => 'Cà chua bi hữu cơ',
                'mota' => 'Cà chua bi đỏ mọng, vỏ mỏng ngọt giòn, canh tác hữu cơ không thuốc bảo vệ thực vật hóa học. Thích hợp ăn sống, làm salad.',
                'don_vi' => 'hộp 500g',
                'gia' => 42000,
                'img' => 'https://images.unsplash.com/photo-1546094096-0df4bcaaa337?auto=format&fit=crop&w=900&q=85',
                'ma_lo' => 'LO-CCB-261201',
                'noi_trong' => 'Đơn Dương, Lâm Đồng',
                'thu_hoach' => '2026-12-01',
                'het_han' => '2026-12-10',
                'sl_nhap' => 60,
                'sl_con' => 50,
                'gia_von' => 27000,
            ],
            [
                'cat' => 'traicay',
                'sup' => 'taynguyen',
                'ten' => 'Bơ sáp 034 Tây Nguyên',
                'mota' => 'Bơ sáp dẻo quánh, cơm vàng ươm béo ngậy, hạt nhỏ, tuyển chọn từ vườn lâu năm trên đất đỏ bazan Đắk Lắk.',
                'don_vi' => 'kg',
                'gia' => 68000,
                'img' => 'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?auto=format&fit=crop&w=900&q=85',
                'ma_lo' => 'LO-BO-261130',
                'noi_trong' => 'Cư M’gar, Đắk Lắk',
                'thu_hoach' => '2026-11-30',
                'het_han' => '2026-12-12',
                'sl_nhap' => 40,
                'sl_con' => 28,
                'gia_von' => 45000,
            ],
            [
                'cat' => 'raucu',
                'sup' => 'dalat',
                'ten' => 'Rau cải ngọt VietGAP',
                'mota' => 'Rau cải ngọt lá xanh non, thu hoạch mỗi sáng, rửa sơ bằng nước sạch và đóng gói thoáng khí, không chất bảo quản.',
                'don_vi' => 'bó 400g',
                'gia' => 18000,
                'img' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=900&q=85',
                'ma_lo' => 'LO-CN-261202',
                'noi_trong' => 'Đức Trọng, Lâm Đồng',
                'thu_hoach' => '2026-12-02',
                'het_han' => '2026-12-06',
                'sl_nhap' => 60,
                'sl_con' => 42,
                'gia_von' => 10000,
            ],
            [
                'cat' => 'traicay',
                'sup' => 'mientay',
                'ten' => 'Cam mật Cao Phong',
                'mota' => 'Cam mọng nước, tép vàng óng, vị ngọt dịu thanh mát giàu vitamin C, cắt tại vườn đúng độ chín tự nhiên.',
                'don_vi' => 'kg',
                'gia' => 52000,
                'img' => 'https://images.unsplash.com/photo-1547514701-42782101795e?auto=format&fit=crop&w=900&q=85',
                'ma_lo' => 'LO-CM-261129',
                'noi_trong' => 'Cao Phong, Hòa Bình',
                'thu_hoach' => '2026-11-29',
                'het_han' => '2026-12-18',
                'sl_nhap' => 80,
                'sl_con' => 60,
                'gia_von' => 34000,
            ],
            [
                'cat' => 'dacsan',
                'sup' => 'taynguyen',
                'ten' => 'Mật ong hoa rừng nguyên chất',
                'mota' => 'Mật ong nguyên chất 100% khai thác theo mùa hoa rừng Tây Nguyên, sánh đặc, thơm dịu, không pha đường.',
                'don_vi' => 'chai 500ml',
                'gia' => 145000,
                'img' => 'https://images.unsplash.com/photo-1587049352851-8d4e89133924?auto=format&fit=crop&w=900&q=85',
                'ma_lo' => 'LO-MO-261115',
                'noi_trong' => 'Kon Plông, Kon Tum',
                'thu_hoach' => '2026-11-15',
                'het_han' => '2027-11-15',
                'sl_nhap' => 30,
                'sl_con' => 18,
                'gia_von' => 98000,
            ],
            [
                'cat' => 'gaongucoc',
                'sup' => 'mientay',
                'ten' => 'Gạo ST25 Lúa Tôm Sóc Trăng',
                'mota' => 'Hạt gạo thon dài trắng trong, cơm dẻo mềm thơm mùi lá dứa tự nhiên, canh tác luân canh lúa - tôm sinh thái.',
                'don_vi' => 'túi 5kg',
                'gia' => 185000,
                'img' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=900&q=85',
                'ma_lo' => 'LO-ST25-261120',
                'noi_trong' => 'Mỹ Xuyên, Sóc Trăng',
                'thu_hoach' => '2026-11-20',
                'het_han' => '2027-05-20',
                'sl_nhap' => 50,
                'sl_con' => 38,
                'gia_von' => 142000,
            ],
            [
                'cat' => 'raucu',
                'sup' => 'dalat',
                'ten' => 'Cà rốt baby Đà Lạt',
                'mota' => 'Cà rốt baby giòn ngọt, màu cam đậm giàu beta-carotene, phù hợp nấu súp, ép nước hoặc nướng mật ong.',
                'don_vi' => 'túi 500g',
                'gia' => 32000,
                'img' => 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?auto=format&fit=crop&w=900&q=85',
                'ma_lo' => 'LO-CR-261201',
                'noi_trong' => 'Lạc Dương, Lâm Đồng',
                'thu_hoach' => '2026-12-01',
                'het_han' => '2026-12-15',
                'sl_nhap' => 55,
                'sl_con' => 44,
                'gia_von' => 20000,
            ],
            [
                'cat' => 'traicay',
                'sup' => 'mientay',
                'ten' => 'Xoài cát Hòa Lộc chín cây',
                'mota' => 'Xoài cát Hòa Lộc Tiền Giang thịt vàng ươm, ít xơ, vị ngọt đậm đà và mùi thơm quyến rũ.',
                'don_vi' => 'kg',
                'gia' => 75000,
                'img' => 'https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=900&q=85',
                'ma_lo' => 'LO-XC-261201',
                'noi_trong' => 'Cái Bè, Tiền Giang',
                'thu_hoach' => '2026-12-01',
                'het_han' => '2026-12-09',
                'sl_nhap' => 36,
                'sl_con' => 26,
                'gia_von' => 54000,
            ],
            [
                'cat' => 'giavi',
                'sup' => 'taynguyen',
                'ten' => 'Tỏi cô đơn Lý Sơn loại 1',
                'mota' => 'Tỏi một tép trồng trên đất cát pha tro núi lửa đảo Lý Sơn, tép chắc, thơm nồng và nhiều tinh dầu tự nhiên.',
                'don_vi' => 'túi 500g',
                'gia' => 135000,
                'img' => 'https://images.unsplash.com/photo-1540148426945-6cf22a6b2383?auto=format&fit=crop&w=900&q=85',
                'ma_lo' => 'LO-TLS-261110',
                'noi_trong' => 'Đảo Lý Sơn, Quảng Ngãi',
                'thu_hoach' => '2026-11-10',
                'het_han' => '2027-04-10',
                'sl_nhap' => 40,
                'sl_con' => 31,
                'gia_von' => 98000,
            ],
            [
                'cat' => 'raucu',
                'sup' => 'dalat',
                'ten' => 'Bông cải xanh hữu cơ',
                'mota' => 'Bông cải xanh (súp lơ) búp chắc, xanh tươi, giàu chất xơ và vitamin K, cắt mới mỗi ngày tại nông trại.',
                'don_vi' => 'bông 450g',
                'gia' => 36000,
                'img' => 'https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?auto=format&fit=crop&w=900&q=85',
                'ma_lo' => 'LO-BCX-261202',
                'noi_trong' => 'Phường 12, Đà Lạt, Lâm Đồng',
                'thu_hoach' => '2026-12-02',
                'het_han' => '2026-12-08',
                'sl_nhap' => 45,
                'sl_con' => 34,
                'gia_von' => 22000,
            ],
            [
                'cat' => 'dacsan',
                'sup' => 'taynguyen',
                'ten' => 'Hạt điều rang muối Bình Phước',
                'mota' => 'Hạt điều size W240 nguyên lụa rang củi truyền thống với muối biển, giòn bùi tự nhiên, đóng hộp hút chân không.',
                'don_vi' => 'hộp 500g',
                'gia' => 165000,
                'img' => 'https://images.unsplash.com/photo-1508061253366-f7da158b6d46?auto=format&fit=crop&w=900&q=85',
                'ma_lo' => 'LO-HD-261125',
                'noi_trong' => 'Bù Đăng, Bình Phước',
                'thu_hoach' => '2026-11-25',
                'het_han' => '2027-05-25',
                'sl_nhap' => 35,
                'sl_con' => 24,
                'gia_von' => 118000,
            ],
        ];

        $insProd = $pdo->prepare(
            "INSERT INTO SAN_PHAM (DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TRANG_THAI)
             VALUES (:dm, :ncc, :ten, :mota, :donvi, :gia, 'DANG_BAN')"
        );
        $insImg = $pdo->prepare(
            "INSERT INTO ANH_SAN_PHAM (SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)
             VALUES (:sp, :url, 'Y')"
        );
        $insBatch = $pdo->prepare(
            "INSERT INTO LO_HANG (SAN_PHAM_ID, MA_LO, NOI_TRONG, NGAY_THU_HOACH, NGAY_HET_HAN, SO_LUONG_NHAP, SO_LUONG_CON, GIA_VON)
             VALUES (:sp, :malo, :noitrong, :thuhoach, :hethan, :slnhap, :slcon, :giavon)"
        );

        $firstProductIds = [];
        foreach ($products as $p) {
            $insProd->execute([
                ':dm' => $catIds[$p['cat']],
                ':ncc' => $supIds[$p['sup']],
                ':ten' => $p['ten'],
                ':mota' => $p['mota'],
                ':donvi' => $p['don_vi'],
                ':gia' => $p['gia'],
            ]);
            $spId = db_last_insert_id($pdo, 'SAN_PHAM');
            $firstProductIds[] = $spId;

            $insImg->execute([
                ':sp' => $spId,
                ':url' => $p['img'],
            ]);

            $insBatch->execute([
                ':sp' => $spId,
                ':malo' => $p['ma_lo'],
                ':noitrong' => $p['noi_trong'],
                ':thuhoach' => $p['thu_hoach'],
                ':hethan' => $p['het_han'],
                ':slnhap' => $p['sl_nhap'],
                ':slcon' => $p['sl_con'],
                ':giavon' => $p['gia_von'],
            ]);
        }

        // Sample reviews from demo customer
        $insRev = $pdo->prepare(
            "INSERT INTO DANH_GIA (NGUOI_DUNG_ID, SAN_PHAM_ID, SO_SAO, NOI_DUNG)
             VALUES (:uid, :sp, :sao, :nd)"
        );
        foreach (array_slice($firstProductIds, 0, 3) as $idx => $spId) {
            $notes = [
                'Dâu tươi rói, đóng hộp cẩn thận, mùi thơm tự nhiên rất ngon!',
                'Cà chua bi ngọt dịu, sạch sẽ, sẽ ủng hộ vườn dài dài.',
                'Bơ sáp dẻo béo, không bị sượng, giao hàng nhanh đúng hẹn.',
            ];
            $insRev->execute([
                ':uid' => $customerId,
                ':sp' => $spId,
                ':sao' => 5,
                ':nd' => $notes[$idx],
            ]);
        }
    });
}
