<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $pegawais = [
            // KEPALA DINAS
            ['nama' => 'Drs. Risjon K. Sunge, M.Si', 'nip' => '196909241989021001', 'jabatan' => 'Kepala Dinas', 'bidang' => 'Kepala Dinas'],

            // I. SEKRETARIAT
            ['nama' => 'Farhwun Basyrewan, ST', 'nip' => '197501082002122005', 'jabatan' => 'Sekretaris', 'bidang' => 'Sekretariat'],
            ['nama' => 'Deibi Cendra Datunsolang, SE, M.Ec.Dev', 'nip' => '197806112003122008', 'jabatan' => 'Pejabat Pengawas', 'bidang' => 'Sekretariat'],
            ['nama' => 'Ramli Mohune, ST, M.Si', 'nip' => '198111042006041010', 'jabatan' => 'Pejabat Pengawas', 'bidang' => 'Sekretariat'],
            ['nama' => 'Irnawati Masia, ST', 'nip' => '197711132006042005', 'jabatan' => 'Fungsional Perencana', 'bidang' => 'Sekretariat'],
            // Pelaksana Sekretariat
            ['nama' => 'Karni Danial Palilatie, SE', 'nip' => '196810012000031007', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],
            ['nama' => 'Sonya Tampanawas, SE', 'nip' => '197508222000122002', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],
            ['nama' => 'Fecky Ferdinand Arsyad, S.Kom', 'nip' => '198503182010011015', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],
            ['nama' => 'Sri Delfi Adam, SE', 'nip' => '198405212010012004', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],
            ['nama' => 'Rachman Darmawan Lahay', 'nip' => '198807092011011001', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],
            ['nama' => 'Sri Wahyuningsih Pakaya, ST', 'nip' => '197802282009012003', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],
            ['nama' => 'Sri Marni Nur.Amd', 'nip' => '198501072010012004', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],
            ['nama' => 'Nurlela Didipu, A.Md', 'nip' => '198311272011012001', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],
            ['nama' => 'Iswan Jusuf Alitu', 'nip' => '197801312007011007', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],
            ['nama' => 'Iramaya Uno', 'nip' => '197702222007012016', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],
            ['nama' => 'Yasrin Hamzah', 'nip' => '197407212009011004', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],
            ['nama' => 'Sofyan Idrus', 'nip' => '197707022014071001', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],
            ['nama' => 'Sutrisno Ibrahim', 'nip' => '198211282008011014', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],
            ['nama' => 'Meikel Talawo', 'nip' => '198505022014071005', 'jabatan' => 'Pelaksana', 'bidang' => 'Sekretariat'],

            // II. BIDANG KELEMBAGAAN DAN PENGAWASAN
            ['nama' => 'Eldat Rahim, SH.M.Si', 'nip' => '197305042007011031', 'jabatan' => 'Kepala Bidang', 'bidang' => 'Bidang Kelembagaan'],
            ['nama' => 'Julia Kinilowarsi Dama, SH, MH', 'nip' => '196907121990032005', 'jabatan' => 'Fungsional Pengawas Koperasi', 'bidang' => 'Bidang Kelembagaan'],
            ['nama' => 'Zainal Hala, S.Sos', 'nip' => '197001081990021001', 'jabatan' => 'Fungsional Pengawas Koperasi', 'bidang' => 'Bidang Kelembagaan'],
            ['nama' => 'Syarifudin Nasaru, SE', 'nip' => '198411052010011004', 'jabatan' => 'Fungsional Pengawas Koperasi', 'bidang' => 'Bidang Kelembagaan'],
            ['nama' => 'Andi Endang Sriwahyuni, ST', 'nip' => '197512312009012003', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Kelembagaan'],
            ['nama' => 'Roslan Gunawan Arsyad, Amd', 'nip' => '198508162010011005', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Kelembagaan'],
            ['nama' => 'Yusuf Ishari Taba, S.Sos', 'nip' => '197805042007011012', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Kelembagaan'],

            // III. BIDANG PEMBERDAYAAN DAN PENGEMBANGAN KOPERASI
            ['nama' => 'Jeffryanto Naue, S.IP, MM', 'nip' => '197612192003121004', 'jabatan' => 'Fungsional Perencana Ahli Muda', 'bidang' => 'Bidang Pemberdayaan Koperasi'],
            ['nama' => 'Yolanda Abdul Wahab Ishak, SE', 'nip' => '197409162009012001', 'jabatan' => 'Fungsional', 'bidang' => 'Bidang Pemberdayaan Koperasi'],
            ['nama' => 'Misran Yusuf, SIP, MM', 'nip' => '197906142009011004', 'jabatan' => 'Fungsional', 'bidang' => 'Bidang Pemberdayaan Koperasi'],
            ['nama' => 'Rita S. Tatudi, Amd', 'nip' => '198408222010012001', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Pemberdayaan Koperasi'],
            ['nama' => 'Lendong Katili, S.Kom', 'nip' => '197911142007011006', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Pemberdayaan Koperasi'],
            ['nama' => 'Ristati Hidiya, S.IP, MM', 'nip' => '197304112007012015', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Pemberdayaan Koperasi'],
            ['nama' => 'Yeni Marhaeni Camaru, SE', 'nip' => '197202102006042004', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Pemberdayaan Koperasi'],
            ['nama' => 'Hamida Hiola. A.Md', 'nip' => '198412102011012002', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Pemberdayaan Koperasi'],
            ['nama' => 'Safrianto Lasaka, S.Pi', 'nip' => '198106012014071002', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Pemberdayaan Koperasi'],
            ['nama' => 'Merlin Onu, A.Md', 'nip' => '198712302011012001', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Pemberdayaan Koperasi'],

            // IV. BIDANG INDUSTRI
            ['nama' => 'Lyla Ramziah Laya, ST, M.Sc', 'nip' => '197512032000122001', 'jabatan' => 'Kepala Bidang', 'bidang' => 'Bidang Industri'],
            ['nama' => 'Renny Indrayani, ST, M.Si', 'nip' => '197203072002122006', 'jabatan' => 'Fungsional Penyuluh', 'bidang' => 'Bidang Industri'],
            ['nama' => 'Fahmi Ihsan, ST.MM', 'nip' => '197706112005011008', 'jabatan' => 'Fungsional Penyuluh', 'bidang' => 'Bidang Industri'],
            ['nama' => 'Ramlah Safei, ST, Msi', 'nip' => '197210192006042009', 'jabatan' => 'Fungsional Penyuluh', 'bidang' => 'Bidang Industri'],
            ['nama' => 'Oterandi Lamhairi, S.IP', 'nip' => '198010052007011012', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Industri'],
            ['nama' => 'Indrawaty Abbas, SE', 'nip' => '197204062009012001', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Industri'],
            ['nama' => 'Budi Darmono, A.Md', 'nip' => '197706232009011004', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Industri'],
            ['nama' => 'Indra Lamusu, SM', 'nip' => '198106232008012026', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Industri'],
            ['nama' => 'Vivi Sopha Kamba', 'nip' => '197909192006042030', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Industri'],
            ['nama' => 'Sofyanti Antu, A.Md', 'nip' => '198404072011012001', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Industri'],
            ['nama' => 'Danial Sahi', 'nip' => '198112212010011001', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Industri'],
            ['nama' => 'Yollaviana Abdullah, A.Md', 'nip' => '197506112006042009', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Industri'],

            // V. BIDANG PERDAGANGAN
            ['nama' => 'Iwan Ahmad Sondakh, SH. MH', 'nip' => '196810042002121005', 'jabatan' => 'Kepala Bidang', 'bidang' => 'Bidang Perdagangan'],
            ['nama' => 'Fauziah Utiarahman, SH, MH', 'nip' => '197109182006042013', 'jabatan' => 'Fungsional Pengawas', 'bidang' => 'Bidang Perdagangan'],
            ['nama' => 'Rizaldy Lihawa, ST', 'nip' => '198409162009011001', 'jabatan' => 'Fungsional Pengawas', 'bidang' => 'Bidang Perdagangan'],
            ['nama' => 'Eka Widyastuti, SH', 'nip' => '198304082010012003', 'jabatan' => 'Fungsional Pengawas', 'bidang' => 'Bidang Perdagangan'],
            ['nama' => 'Yusni Nggule, S.IP', 'nip' => '197402152007012019', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Perdagangan'],
            ['nama' => 'Mohamad Ismail Sunge', 'nip' => '198111122010012001', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Perdagangan'],
            ['nama' => 'Rahmawaty Rahim, SH', 'nip' => '198705202010012001', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Perdagangan'],
            ['nama' => 'Erwinsyah Lamalani, ST, M.Si', 'nip' => '198207142011011001', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Perdagangan'],
            ['nama' => 'Rizvy Rusmini Herizal, A.Md', 'nip' => '198804202011012001', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Perdagangan'],
            ['nama' => 'Rini Rivanny Hilipito, SH', 'nip' => '198401162011012001', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Perdagangan'],
            ['nama' => 'Ardam Bata', 'nip' => '198002162010011003', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Perdagangan'],
            ['nama' => 'Ervina U. Menu', 'nip' => '197504042010012001', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Perdagangan'],
            ['nama' => 'Hendriyanto Cono', 'nip' => '198201172008011012', 'jabatan' => 'Pelaksana', 'bidang' => 'Bidang Perdagangan'],

            // VI. UPT. B P S M B
            ['nama' => 'Ishak Rahman Salandra, ST, M. Ec.Dev', 'nip' => '197306152002121007', 'jabatan' => 'Kepala UPTD', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Sri Dewi Suma, ST, M.Eng', 'nip' => '197504152006042007', 'jabatan' => 'Pejabat Pengawas', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Deyvie Wardani Kadir, ST', 'nip' => '198012312008022001', 'jabatan' => 'Pejabat Pengawas', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Noviyanti S. Y. Tilolango, ST', 'nip' => '198411292008022001', 'jabatan' => 'Fungsional Penguji Mutu', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Ivone Nela Hala, S. Farm', 'nip' => '198509232008022002', 'jabatan' => 'Fungsional Penguji Mutu', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Ulfa Abdullah Melu Otolomo, ST', 'nip' => '197903072010012004', 'jabatan' => 'Fungsional Penguji Mutu', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Safitri Utiarachman, S.Si', 'nip' => '198009092010012003', 'jabatan' => 'Fungsional Penguji Mutu', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Santi Kaluku, ST', 'nip' => '197708092011012001', 'jabatan' => 'Fungsional Penguji Mutu', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Wibren Rygen Jacobus, A.Md', 'nip' => '198012312010011006', 'jabatan' => 'Fungsional Penguji Mutu', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Deasy Anggriani Ibrahim.SE', 'nip' => '198412092009012002', 'jabatan' => 'Pelaksana', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Tahir Isa, S.Ap', 'nip' => '197109082007011021', 'jabatan' => 'Pelaksana', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Bunga Muriana Mahmudy, S.PI', 'nip' => '198112212005012010', 'jabatan' => 'Pelaksana', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Santi Haryanty, ST', 'nip' => '198002022010012001', 'jabatan' => 'Pelaksana', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Romin Ishak', 'nip' => '198006102008011016', 'jabatan' => 'Pelaksana', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Evrien Hasiru, A.Md', 'nip' => '198904142011012002', 'jabatan' => 'Pelaksana', 'bidang' => 'UPT BPSMB'],
            ['nama' => 'Lili Botutihe.SAP', 'nip' => '198602162010012026', 'jabatan' => 'Pelaksana', 'bidang' => 'UPT BPSMB'],

            ['nama' => 'Sofyan Monoarfa,S.IP', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Moh. Taufik Masulili', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Noldy Yusuf', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Ivan lincewas', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Rian Mopangga', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Andi Nur Awalia Muis', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Hasyim Alimun', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Fatrawati Ney,S.SI', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Aslan Adam', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Hasrul Arafah', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Ardin Atiki', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Nurhayati Husain', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Melya Djafar,S.ip', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Wawan Mahmud, S.Kom', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Nurhayati Amir', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Nur Alim Magu', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Sepriyanti Manti, SE', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Sarlina Musa', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Nurhayati Taniu, STP', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Irawati Hasyim', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Ningsih Nasila', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Afandi H. Dunggio, ST', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Chandra B. P. Damopoli, SH', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Nadhirah Nadjib.S.Pd', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Muhlis Lanti', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Didin Lonto', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Syahril Lagata', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Gilang Izraq Talsitas Sondakh', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Agustinto Aliyafi', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Andika Ramlah Maliki', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Paical Mootalu', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Ismail Ayuba', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Yusna Ismail, SE', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Mundzir kono,A.md', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Ismail Syahril H. Pakai', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Ferawaty Nurkamiden, SE', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Fatma Mohamad, SE', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Wahidun Dehimeli, SP', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Dita Nurdiah Podungge, SP', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Dela Puspita Mantulangi', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Aliansyah Podungge, S.Kom', 'nip' => null, 'jabatan' => null, 'bidang' => null],
            ['nama' => 'Samin Pakaya', 'nip' => null, 'jabatan' => null, 'bidang' => null],

            ['nama' => 'Sofyan Monoarfa,S.IP', 'nip' => '198409152025211074', 'jabatan' => 'Staf Sekretariat', 'bidang' => 'Sekretariat'],
            ['nama' => 'Noldy Yusuf', 'nip' => '197906012025211055', 'jabatan' => 'Staf Sekretariat', 'bidang' => 'Sekretariat'],
            ['nama' => 'Ivan lincewas', 'nip' => '197811222025211053', 'jabatan' => 'Staf Sekretariat', 'bidang' => 'Sekretariat'],
            ['nama' => 'Rian Mopangga', 'nip' => '199305292025211057', 'jabatan' => 'Staf Sekretariat', 'bidang' => 'Sekretariat'],
            ['nama' => 'Aslan Adam', 'nip' => '199111062025211062', 'jabatan' => 'Staf Sekretariat', 'bidang' => 'Sekretariat'],
            ['nama' => 'Melya Djafar,S.ip', 'nip' => '198403262025212043', 'jabatan' => 'Staf Sekretariat', 'bidang' => 'Sekretariat'],

            // BAGIAN UMKM
            ['nama' => 'Hasyim Alimun', 'nip' => '197206062025211036', 'jabatan' => 'Staf UMKM', 'bidang' => 'UMKM'],
            ['nama' => 'Ningsih Nasila', 'nip' => '198404092025212040', 'jabatan' => 'Staf UMKM', 'bidang' => 'UMKM'],
            ['nama' => 'Ismail Ayuba', 'nip' => '197811102025211068', 'jabatan' => 'Staf UMKM', 'bidang' => 'UMKM'],
            ['nama' => 'Fatma Mohamad, SE', 'nip' => '198501062025212038', 'jabatan' => 'Staf UMKM', 'bidang' => 'UMKM'],
            ['nama' => 'Wahidun Dehimeli, SP', 'nip' => '199109232025211066', 'jabatan' => 'Staf UMKM', 'bidang' => 'UMKM'],
            ['nama' => 'Aliansyah Podungge, S.Kom', 'nip' => '199410312025211034', 'jabatan' => 'Staf UMKM', 'bidang' => 'UMKM'],

            // BAGIAN KOPERASI
            ['nama' => 'Fatrawati Ney,S.SI', 'nip' => '199004092025212067', 'jabatan' => 'Staf Koperasi', 'bidang' => 'Koperasi'],
            ['nama' => 'Yusna Ismail, SE', 'nip' => '198005292025212022', 'jabatan' => 'Staf Koperasi', 'bidang' => 'Koperasi'],

            // BAGIAN INDUSTRI
            ['nama' => 'Hasrul Arafah', 'nip' => '199211142025211070', 'jabatan' => 'Staf Industri', 'bidang' => 'Industri'],
            ['nama' => 'Ardin Atiki', 'nip' => '199507022025211055', 'jabatan' => 'Staf Industri', 'bidang' => 'Industri'],
            ['nama' => 'Nurhajati Husain', 'nip' => '197804122025212029', 'jabatan' => 'Staf Industri', 'bidang' => 'Industri'],
            // ['nama' => 'Wawan Mahmud, S.Kom', 'nip' => '199109232025211066', 'jabatan' => 'Staf Industri', 'bidang' => 'Industri'],
            ['nama' => 'Nurhayati Amir', 'nip' => '199303152025212101', 'jabatan' => 'Staf Industri', 'bidang' => 'Industri'],
            ['nama' => 'Nur Alim Magu', 'nip' => '199811022025211026', 'jabatan' => 'Staf Industri', 'bidang' => 'Industri'],
            ['nama' => 'Nurhayati Taniu, STP', 'nip' => '197702032025212011', 'jabatan' => 'Staf Industri', 'bidang' => 'Industri'],
            ['nama' => 'Didin Lonto', 'nip' => '199201092025211075', 'jabatan' => 'Staf Industri', 'bidang' => 'Industri'],

            // BAGIAN PERDAGANGAN & BPSMB
            ['nama' => 'Moh. Taufik Masulili', 'nip' => '198312042025211050', 'jabatan' => 'Staf Perdagangan', 'bidang' => 'Perdagangan'],
            ['nama' => 'Sepriyanti Manti, SE', 'nip' => '199309282025212065', 'jabatan' => 'Staf Perdagangan', 'bidang' => 'Perdagangan'],
            ['nama' => 'Irawati Hasyim', 'nip' => '198802032025212058', 'jabatan' => 'Staf BPSMB', 'bidang' => 'BPSMB'],
        ];

        foreach ($pegawais as $pegawai) {
            Pegawai::create($pegawai);
        }
    }
}
