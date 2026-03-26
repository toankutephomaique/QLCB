<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ConfigOverview;

class ConfigSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
        public function run(): void
    {
        $introductionContent = '<p>
            Kính chào Quý vị và các bạn!
        </p>

        <p>
            Thay mặt toàn thể cán bộ, chiến sĩ Đội Sát hạch, cấp Giấy phép lái xe cơ giới đường bộ - Phòng Cảnh sát Giao thông, Công an tỉnh Quảng Ninh, tôi xin trân trọng chào mừng Quý vị và các bạn đã quan tâm đến hoạt động của Đội.
        </p>

        <p>
            Đội Sát hạch, cấp GPLX CGĐB được thành lập với sứ mệnh đảm bảo công tác sát hạch cấp Giấy phép lái xe cơ giới đường bộ trên địa bàn tỉnh Quảng Ninh, góp phần nâng cao chất lượng đào tạo và sát hạch lái xe, đảm bảo trật tự an toàn giao thông.
        </p>

        <p>
            Với đội ngũ cán bộ, chiến sĩ được đào tạo bài bản, tâm huyết và giàu kinh nghiệm, chúng tôi luôn nỗ lực hoàn thành xuất sắc nhiệm vụ được giao, phục vụ nhân dân một cách tốt nhất.
        </p>

       <blockquote>
            "Đội ngũ cán bộ, chiến sĩ của Đội luôn đặt lợi ích của nhân dân lên hàng đầu, thực hiện nghiêm túc các quy định của pháp luật, góp phần xây dựng một nền giao thông an toàn, văn minh."
        </blockquote>

        <p>
            Trong những năm qua, Đội đã không ngừng phát triển và hoàn thiện, từ cơ sở vật chất, trang thiết bị đến chất lượng đội ngũ. Chúng tôi tự hào là đơn vị tiên phong trong việc ứng dụng công nghệ thông tin vào công tác sát hạch, tạo sự minh bạch, công bằng và hiện đại trong quy trình cấp phép.
        </p>

        <p>
            Website này được xây dựng nhằm cung cấp thông tin về tổ chức, hoạt động và thành tích của Đội, đồng thời là cầu nối giữa Đội với nhân dân và các cơ quan, đơn vị có liên quan. Chúng tôi mong nhận được sự quan tâm, góp ý và ủng hộ của Quý vị để Đội ngày càng hoàn thiện hơn.
        </p>

        <p style="margin-top: 32px; font-weight: 600; text-align: right;">
            Trân trọng!<br>
            <span style="color: var(--text-sub); font-weight: 400;">Đội trưởng Đội Sát hạch, cấp GPLX CGĐB</span>
        </p>';

        ConfigOverview::setValue('introduction', $introductionContent);

        $functionsContent = '<!-- CHỨC NĂNG -->
<div class="content-card">
    <h2 class="section-title">
        <span class="section-icon">⚙️</span>
        Chức năng
    </h2>
    <div class="section-content">
        <p>
            Đội Sát hạch, cấp Giấy phép lái xe cơ giới đường bộ có chức năng tham mưu giúp Trưởng phòng Cảnh sát Giao thông
            thực hiện công tác quản lý nhà nước về sát hạch và cấp Giấy phép lái xe cơ giới đường bộ trên địa bàn tỉnh
            Quảng Ninh theo quy định của pháp luật.
        </p>
    </div>
</div>

<!-- NHIỆM VỤ -->
<div class="content-card">
    <h2 class="section-title">
        <span class="section-icon">📋</span>
        Nhiệm vụ cụ thể
    </h2>
    <div class="section-content">
        <ol>
            <li>
                <strong>Tổ chức sát hạch lái xe:</strong> Tiến hành sát hạch kiến thức pháp luật về giao thông đường bộ và
                sát hạch thực hành lái xe cho người học lái xe các hạng A1, A2, A3, A4, B1, B2, C, D, E, F theo quy định.
            </li>
            <li>
                <strong>Cấp và quản lý GPLX:</strong> Cấp, cấp lại, đổi, điều chỉnh Giấy phép lái xe cơ giới đường bộ;
                Thu hồi, tạm giữ GPLX theo thẩm quyền và quy định của pháp luật.
            </li>
            <li>
                <strong>Kiểm tra, giám sát:</strong> Kiểm tra, giám sát hoạt động của các cơ sở đào tạo lái xe trên địa
                bàn; Phát hiện và xử lý các vi phạm trong hoạt động đào tạo và sát hạch lái xe.
            </li>
            <li>
                <strong>Quản lý cơ sở dữ liệu:</strong> Xây dựng và quản lý cơ sở dữ liệu về GPLX; Kết nối, trao đổi thông
                tin với Cục Cảnh sát Giao thông (Bộ Công an) và các đơn vị có liên quan.
            </li>
            <li>
                <strong>Tuyên truyền, phổ biến pháp luật:</strong> Tuyên truyền, phổ biến pháp luật về trật tự an toàn giao
                thông đường bộ; Hướng dẫn, giải đáp thắc mắc của người dân về sát hạch và cấp GPLX.
            </li>
            <li>
                <strong>Công tác hành chính:</strong> Tiếp nhận hồ sơ, giải quyết thủ tục hành chính liên quan đến sát
                hạch và cấp GPLX; Đảm bảo quy trình minh bạch, công khai, đúng quy định.
            </li>
            <li>
                <strong>Nghiên cứu, ứng dụng công nghệ:</strong> Nghiên cứu, đề xuất ứng dụng khoa học công nghệ vào hoạt
                động sát hạch, cấp phép; Hiện đại hóa quy trình làm việc, nâng cao chất lượng phục vụ.
            </li>
            <li>
                <strong>Phối hợp liên ngành:</strong> Phối hợp với các phòng, ban chức năng thuộc Công an tỉnh, Sở GTVT và
                các cơ quan liên quan trong công tác quản lý hoạt động đào tạo, sát hạch lái xe.
            </li>
        </ol>
    </div>
</div>

<!-- ĐỊNH HƯỚNG -->
<div class="content-card">
    <h2 class="section-title">
        <span class="section-icon">🎯</span>
        Định hướng phát triển
    </h2>
    <div class="section-content">
        <p>
            Trong những năm tới, Đội sẽ tiếp tục nâng cao chất lượng hoạt động, hiện đại hóa cơ sở vật chất, trang thiết bị,
            ứng dụng mạnh mẽ công nghệ 4.0, trí tuệ nhân tạo (AI) vào công tác sát hạch và quản lý GPLX.
        </p>

        <div class="highlight-box">
            <h4>Mục tiêu phấn đấu</h4>
            <p>
                "Trở thành đơn vị tiên phong trong cả nước về ứng dụng công nghệ số trong công tác sát hạch và cấp GPLX,
                đảm bảo sự minh bạch, công bằng, phục vụ nhân dân tốt nhất, góp phần xây dựng văn hóa giao thông văn minh,
                an toàn trên địa bàn tỉnh Quảng Ninh."
            </p>
        </div>

        <p>
            <strong>Các hướng ưu tiên:</strong>
        </p>
        <ul>
            <li>Đầu tư nâng cấp hệ thống camera giám sát, thiết bị sát hạch tự động</li>
            <li>Xây dựng ứng dụng di động phục vụ tra cứu, đặt lịch sát hạch online</li>
            <li>Số hóa hoàn toàn quy trình cấp phép, giảm thiểu thời gian chờ đợi</li>
            <li>Nâng cao năng lực chuyên môn nghiệp vụ cho đội ngũ CBCS</li>
            <li>Tăng cường phối hợp liên ngành trong công tác quản lý đào tạo, sát hạch lái xe</li>
        </ul>
    </div>
</div>';

        $historyContent = '<div class="timeline">
    <div class="timeline-item">
        <div class="timeline-year">Năm 2010</div>
        <div class="timeline-content">
            <p>
                Ngày 15/3/2010, Đội Sát hạch, cấp GPLX CGĐB được thành lập theo Quyết định số 123/QĐ-CAT của Giám đốc Công an tỉnh Quảng Ninh, trực thuộc Phòng Cảnh sát Giao thông.
            </p>
            <p>
                Ban đầu, Đội có 8 cán bộ, chiến sĩ với nhiệm vụ chính là tổ chức sát hạch và cấp Giấy phép lái xe cho các hạng xe cơ giới đường bộ trên địa bàn tỉnh.
            </p>
        </div>
    </div>

    <div class="timeline-item">
        <div class="timeline-year">Năm 2015</div>
        <div class="timeline-content">
            <p>
                Đội được tăng cường biên chế lên 12 cán bộ, chiến sĩ. Đầu tư nâng cấp cơ sở vật chất, trang thiết bị phục vụ công tác sát hạch, ứng dụng công nghệ thông tin vào quy trình cấp phép.
            </p>
            <p>
                Đội được Bộ Công an tặng Bằng khen vì đã có thành tích xuất sắc trong công tác sát hạch, góp phần đảm bảo trật tự an toàn giao thông.
            </p>
        </div>
    </div>

    <div class="timeline-item">
        <div class="timeline-year">Năm 2020</div>
        <div class="timeline-content">
            <p>
                Triển khai thực hiện Nghị định 139/2018/NĐ-CP về quy định xử phạt vi phạm hành chính trong lĩnh vực giao thông đường bộ. Đội tiếp tục đầu tư nâng cấp hệ thống camera giám sát, thiết bị sát hạch hiện đại.
            </p>
            <p>
                Biên chế Đội tăng lên 14 cán bộ, chiến sĩ, đáp ứng nhu cầu sát hạch ngày càng tăng của nhân dân.
            </p>
        </div>
    </div>

    <div class="timeline-item">
        <div class="timeline-year">Năm 2023</div>
        <div class="timeline-content">
            <p>
                Đội được nâng cấp toàn diện cơ sở vật chất, áp dụng công nghệ số hóa toàn bộ quy trình sát hạch và cấp phép. Xây dựng hệ thống quản lý trực tuyến, minh bạch hóa thông tin.
            </p>
            <p>
                UBND tỉnh Quảng Ninh tặng Cờ thi đua xuất sắc, Bộ Công an tặng Bằng khen Tập thể.
            </p>
        </div>
    </div>

    <div class="timeline-item">
        <div class="timeline-year">Năm 2025 - Hiện tại</div>
        <div class="timeline-content">
            <p>
                Đội đang tiếp tục hoàn thiện và nâng cao chất lượng công tác sát hạch, cấp phép. Đẩy mạnh ứng dụng trí tuệ nhân tạo (AI) và công nghệ 4.0 vào hoạt động nghiệp vụ.
            </p>
            <p>
                Đội hiện có 14 cán bộ, chiến sĩ, gồm 1 Đội trưởng, 3 Phó đội trưởng và 10 cán bộ chiến sĩ, sẵn sàng thực hiện mọi nhiệm vụ được giao.
            </p>
        </div>
    </div>
</div>

<div class="content-card">
    <h3 class="section-title">Chi bộ Đội Sát hạch, cấp GPLX CGĐB</h3>
    <div class="section-content">
        <p>
            Chi bộ Đội Sát hạch, cấp GPLX CGĐB được thành lập ngày 20/5/2012 theo Quyết định số 456/QĐ-ĐU của Ban Thường vụ Đảng ủy Công an tỉnh Quảng Ninh, trực thuộc Đảng bộ Phòng Cảnh sát Giao thông.
        </p>
        <p>
            <strong>Chức năng, nhiệm vụ:</strong>
        </p>
        <ul>
            <li>Lãnh đạo toàn diện mọi mặt công tác của Đội theo Nghị quyết, Chỉ thị của Đảng, chính sách pháp luật của Nhà nước và quy định của Công an nhân dân.</li>
            <li>Giáo dục chính trị, tư tưởng cho đảng viên và quần chúng, nâng cao nhận thức, trách nhiệm trong thực hiện nhiệm vụ.</li>
            <li>Xây dựng Chi bộ trong sạch, vững mạnh, nâng cao năng lực lãnh đạo và sức chiến đấu của tổ chức Đảng.</li>
            <li>Phát huy vai trò tiên phong, gương mẫu của đảng viên trong mọi hoạt động của Đội.</li>
        </ul>
        <p>
            <strong>Cơ cấu tổ chức:</strong><br>
            Chi bộ hiện có 9 đồng chí đảng viên, gồm:
        </p>
        <ul>
            <li>Bí thư Chi bộ: 01 đồng chí (kiêm Đội trưởng)</li>
            <li>Phó Bí thư: 01 đồng chí</li>
            <li>Ủy viên Ban Chấp hành: 01 đồng chí</li>
            <li>Đảng viên: 06 đồng chí</li>
        </ul>
        <p>
            Qua các nhiệm kỳ, Chi bộ luôn hoàn thành xuất sắc nhiệm vụ, được cấp trên tặng nhiều Bằng khen, Giấy khen. Chi bộ đã xây dựng và phát triển được một tập thể đoàn kết, thống nhất, năng động, sáng tạo, góp phần hoàn thành tốt mọi nhiệm vụ được giao.
        </p>
    </div>
</div>';

        $configs = [
            [
                'key' => 'introduction',
                'val' => $introductionContent,
            ],
            [
                'key' => 'functions',
                'val' => $functionsContent,
            ],
            [
                'key' => 'history',
                'val' => $historyContent,
            ],
        ];

        foreach ($configs as $config) {
            ConfigOverview::updateOrCreate(
                ['key' => $config['key']],
                ['val' => $config['val']]
            );
        }
    }
}