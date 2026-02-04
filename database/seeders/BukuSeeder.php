<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('buku')->insert([
            [
                'id_buku' => 1,
                'kode_buku' => 'BK001',
                'judul_buku' => 'Laravel untuk Pemula',
                'penulis' => 'Fahmy',
                'penerbit' => 'Tech Press',
                'tanggal_terbit' => '2023-01-01',
                'kategori_id' => 2,
                'stok' => 10,
                'created_at' => now(),
                'updated_at' => now(),
                'sampul' => '1.jpg',
                'deskripsi' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Recusandae suscipit nulla voluptate iusto, alias dicta sint ipsam corporis cum, veritatis veniam dignissimos? Molestias illo est ipsum excepturi quia cupiditate vitae sapiente, error hic commodi expedita? Porro, est alias blanditiis, veritatis dolore tenetur provident nulla, corporis perspiciatis numquam cum eos fuga odit sapiente facere reiciendis quia laborum eum. Neque aliquid tenetur aspernatur ullam voluptatum, veniam distinctio harum hic nobis ea saepe temporibus aliquam laborum voluptate qui enim exercitationem possimus minima fugiat. Alias cum non iusto asperiores earum eos quidem voluptatem vitae impedit saepe? Iusto ipsam ratione, similique laboriosam quos odio, enim nobis maxime recusandae rerum neque itaque impedit quasi deleniti mollitia distinctio nam, eaque numquam rem? Recusandae, temporibus earum unde molestias quia deserunt similique cupiditate enim, distinctio adipisci quas hic aliquid, deleniti nemo rem laborum fugit. Numquam ipsa facilis nesciunt laboriosam officiis ab amet? Velit repudiandae totam voluptas qui maiores enim praesentium adipisci nemo culpa officia quidem accusamus, provident modi animi explicabo rem dignissimos ab vero libero voluptates, neque quia eos veritatis pariatur. Ad delectus quod excepturi exercitationem temporibus natus blanditiis sapiente consequuntur nisi praesentium voluptatibus ducimus totam nihil vel fugiat, aliquid deserunt architecto harum, voluptatum perspiciatis obcaecati dignissimos pariatur? Voluptatum minima odit unde, nobis accusantium dolore eum dolor. Qui assumenda, minus expedita culpa laudantium magni similique quas sed alias nesciunt ullam impedit accusamus est placeat nemo incidunt. Commodi sapiente quibusdam voluptatem officiis pariatur consequuntur, praesentium vel, molestiae totam veritatis sint quam. Quam, quidem? Maiores saepe expedita quis ratione voluptas, unde reiciendis dicta magni, enim esse nulla harum cumque illo sequi. Esse, beatae laudantium sit accusamus quaerat voluptatum ut. Nihil magni quasi modi magnam. Accusantium quia blanditiis nemo unde fugiat, eius asperiores repudiandae corporis beatae minus consequatur tempore at expedita ratione ipsam quaerat fugit temporibus architecto eaque itaque reprehenderit consectetur? Numquam.'
            ]
        ]);
    }
}
