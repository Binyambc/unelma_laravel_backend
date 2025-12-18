<?php

namespace Database\Seeders;

use App\Models\Career_Apply;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CareerApplySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $careerApplications = [
            [
                'name' => 'Arjun Sharma',
                'email' => 'arjun.sharma@example.com',
                'career_id' => 1,
                'user_id' => 1,
                'CV' => 'cv/arjun_sharma.pdf',
                'is_read' => false,
                'cover_text' => 'I enjoy building scalable applications and solving complex problems. I believe my experience with Laravel and React makes me a strong candidate for this role.',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'name' => 'Arjun Sharma',
                'email' => 'arjun.sharma@example.com',
                'career_id' => 3,
                'user_id' => 1,
                'CV' => 'cv/arjun_sharma.pdf',
                'is_read' => true,
                'cover_text' => 'I am highly interested in this role as it aligns perfectly with my passion for backend development and system architecture.',
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(2),
            ],
            [
                'name' => 'Maria Johansson',
                'email' => 'maria.johansson@example.com',
                'career_id' => 2,
                'user_id' => 2,
                'CV' => 'cv/maria_johansson.pdf',
                'is_read' => false,
                'cover_text' => 'Designing intuitive user experiences is what motivates me. I love turning complex ideas into clean and user-friendly interfaces.',
                'created_at' => now()->subDays(7),
                'updated_at' => now()->subDays(7),
            ],
            [
                'name' => 'Daniel Novak',
                'email' => 'daniel.novak@example.com',
                'career_id' => 1,
                'user_id' => 4,
                'CV' => 'cv/daniel_novak.pdf',
                'is_read' => true,
                'cover_text' => 'I have strong experience in full-stack development and enjoy working closely with cross-functional teams to deliver reliable solutions.',
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(9),
            ],
            [
                'name' => 'Sara Williams',
                'email' => 'sara.williams@example.com',
                'career_id' => 4,
                'user_id' => 6,
                'CV' => 'cv/sara_williams.pdf',
                'is_read' => false,
                'cover_text' => 'Cloud technologies excite me, and I am eager to contribute my skills in building secure and scalable infrastructure solutions.',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'name' => 'Ahmed Hassan',
                'email' => 'ahmed.hassan@example.com',
                'career_id' => 5,
                'user_id' => 7,
                'CV' => 'cv/ahmed_hassan.pdf',
                'is_read' => false,
                'cover_text' => 'Cybersecurity is not just a job for me, but a responsibility. I am committed to protecting systems and ensuring data integrity.',
                'created_at' => now()->subDays(6),
                'updated_at' => now()->subDays(6),
            ],
            [
                'name' => 'Ahmed Hassan',
                'email' => 'ahmed.hassan@example.com',
                'career_id' => 1,
                'user_id' => 7,
                'CV' => 'cv/ahmed_hassan.pdf',
                'is_read' => true,
                'cover_text' => "This role would allow me to apply my technical knowledge while continuing to grow in secure software development practices. lorem1000 Lorem ipsum dolor, sit amet consectetur adipisicing elit. Perspiciatis quis tenetur ad praesentium hic, qui quibusdam aperiam odit deserunt nesciunt quod eius eveniet asperiores quo velit eum expedita. Nobis voluptatibus omnis, deserunt reiciendis earum expedita aliquid ipsam et exercitationem obcaecati quis quia. Eius molestias necessitatibus debitis, dolore illum aspernatur quibusdam unde cum dignissimos commodi beatae quos voluptatum quas fugit ullam tempore minus atque quo ipsam sequi? Eum nihil enim fugiat officiis maiores, quis rerum. Iure soluta dignissimos suscipit voluptates sit distinctio nesciunt, beatae quaerat, nihil temporibus sunt necessitatibus tenetur, deleniti eius sed velit in reiciendis expedita assumenda voluptas quas ipsum recusandae corporis. Sapiente dolor consequatur odio temporibus exercitationem. Beatae vitae, id error quaerat soluta possimus velit non quia illum tempore ut exercitationem inventore dolorum neque! Esse illo dolorem cumque iure perspiciatis odio asperiores neque quisquam totam culpa tenetur blanditiis magnam, sit rem deserunt velit minus autem, ex sunt deleniti qui tempore labore fugit. In rem, perspiciatis provident corporis asperiores placeat animi nisi omnis nam illum tempora? Pariatur nostrum dolor totam possimus voluptatum, animi ab ex provident temporibus maxime corrupti perferendis quod? Sunt, debitis eveniet commodi adipisci saepe dolores, quas ullam soluta officia voluptate libero quasi eos similique non repudiandae unde ipsum autem illo perferendis maiores cum rem fuga explicabo harum! Distinctio blanditiis, fugit ipsa, ullam provident, doloremque facilis voluptates eius debitis eum excepturi ipsam! Id aperiam obcaecati amet repellat, totam deserunt nemo! A, aperiam ullam minus nam magnam aut, amet quia ipsa sint porro optio delectus reiciendis. Quae maiores dolor porro, laboriosam ab dignissimos tempore labore sint molestias iure dicta, obcaecati laudantium. Assumenda explicabo, esse asperiores animi molestias expedita dicta sint laboriosam odit rem eaque tempora ad necessitatibus maiores dolor doloribus distinctio voluptatibus recusandae ullam ex! Eum voluptate veniam eius officia saepe hic earum, corrupti doloribus adipisci vero sint recusandae sunt pariatur possimus inventore doloremque nostrum totam, ratione ab iste ducimus esse? Nemo, veniam odit corporis fugit laboriosam culpa iure similique dolor odio consectetur consequatur totam eligendi itaque! Amet ab officiis nihil fugiat, quasi illo nisi excepturi ratione, necessitatibus tempore sapiente recusandae sed exercitationem saepe earum quae quo nemo aspernatur cumque perspiciatis consectetur blanditiis similique optio. Voluptate, quos! Laboriosam delectus ipsum dolores quia, voluptatibus fugit repudiandae? Adipisci incidunt cum laudantium ex enim quod cumque velit id facere ullam! Neque odio deserunt ipsa culpa reiciendis consequatur asperiores commodi unde fugiat? Quo perspiciatis similique vero dolorem enim officia delectus distinctio assumenda architecto. Perferendis sint atque id, recusandae, enim minima, quas iste quia incidunt at vero mollitia ad sed cupiditate. Doloremque nulla optio sapiente magni officia alias sed doloribus in. Illum aliquid magni optio accusantium nesciunt aliquam dicta quia beatae! Reiciendis facere quae accusamus veniam iste architecto voluptatibus maxime eligendi ut? Maiores blanditiis alias ipsum commodi tempora corporis rerum fugit qui asperiores! Veritatis nulla sed quae rem atque, dicta quod quaerat incidunt consectetur sit nam culpa quia voluptatem harum blanditiis eos, laborum reprehenderit nemo repellat esse, aliquam nesciunt magni sequi amet. Quae cum incidunt id quos sint dolore non nulla! Tenetur voluptates ad libero, odit molestiae ipsam saepe. Nihil necessitatibus, eligendi nesciunt, architecto debitis vitae nobis eveniet hic ab illo praesentium maiores animi ipsum tempora repellendus iste, est quos expedita consectetur doloremque similique cumque. Voluptate molestias iusto animi? Deserunt perferendis recusandae voluptas nihil, doloremque dolor vero dolorum architecto excepturi quisquam. Voluptatem praesentium quam ducimus odit quasi laborum aliquam quas, dolore error labore, consequuntur similique asperiores earum impedit facilis natus odio blanditiis! Nostrum aliquid nobis voluptatum odio doloremque rerum consequatur repellendus ratione totam fugiat accusamus earum deserunt iste necessitatibus harum molestiae, reiciendis sed officia voluptate minima perferendis facere atque alias quaerat. Numquam, sint pariatur vel eveniet veritatis mollitia? Voluptate officia aut rerum? Modi dolorem porro minus beatae repellendus architecto enim, accusantium quod odio, possimus, expedita laudantium illo similique fugit magnam! Consequuntur porro possimus mollitia dolore facilis deleniti libero quisquam similique sint tempora enim vero blanditiis et amet voluptate ab, vitae molestias voluptatibus. Sunt vitae unde excepturi nostrum laborum est minima! Fuga officia praesentium delectus reiciendis cumque quisquam sunt dolorum animi quod voluptas voluptates, aspernatur quo officiis dolorem eaque pariatur iste distinctio architecto qui nihil eveniet omnis unde! Voluptates, earum laborum. Dolorum error fugiat nihil velit nostrum voluptates magni sint nisi nemo maiores inventore quo blanditiis earum ipsa temporibus incidunt ullam atque, odio quam sequi ab, iusto dolor? Nisi consequuntur magni reiciendis rerum eius facere, vel ab atque commodi odit neque, quasi repellat amet non tempora minus itaque dolorum! Nisi facilis repudiandae quia quae harum architecto minus odio quas quos debitis, quasi voluptatum minima eius voluptates inventore laudantium placeat blanditiis provident veritatis vero commodi magni. Vitae, animi debitis excepturi dicta blanditiis quos magni natus cum aspernatur, quas aut, provident dolorum illo! Minima natus dignissimos quam nam laboriosam? Quibusdam in rem fuga vero ullam perspiciatis odit aliquam quo facere neque, quasi numquam dolore voluptate nihil placeat quia magni nulla soluta minima molestias aspernatur? Nisi delectus nihil aut dolores! Necessitatibus, sint accusantium delectus cum quas asperiores deserunt mollitia aliquam doloribus quis laudantium laboriosam ab provident a natus minus? Temporibus laudantium eum voluptates ipsa harum, consequatur itaque dolore, totam ratione ut error adipisci cupiditate ex, doloribus sint. Incidunt in consectetur doloribus libero nulla, modi aliquid eum nisi enim dolore placeat sapiente accusantium, ratione amet expedita exercitationem. Aspernatur dolor eius sit molestiae enim culpa laudantium modi esse dolorum odit nemo fuga magnam, fugiat exercitationem repellat vero temporibus. Qui consectetur ipsum nesciunt iste dignissimos sint laboriosam tempore vel sunt quaerat exercitationem dolore praesentium asperiores necessitatibus natus itaque dicta facere repellendus nobis, ipsam molestiae. Incidunt fuga commodi quisquam perspiciatis, harum amet dolorum corrupti voluptatem ipsa illo hic nobis est id animi molestiae autem consequatur, nam nesciunt! Quod nihil aperiam sed? At deserunt nam, delectus laboriosam ut doloremque odit consequuntur blanditiis amet, quisquam reprehenderit dolorum aliquid modi hic! Officia natus numquam aspernatur quibusdam error ea odio sequi perferendis expedita ratione soluta perspiciatis minima quis blanditiis ab sapiente tempora quos, officiis consequuntur placeat eligendi! Modi, quidem dolores quod nam laboriosam excepturi autem rerum repellat culpa, blanditiis laudantium! Itaque, dolorem debitis! Consequuntur, expedita sint?",
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(3),
            ],
            [
                'name' => 'Emily Chen',
                'email' => 'emily.chen@example.com',
                'career_id' => 2,
                'user_id' => 9,
                'CV' => 'cv/emily_chen.pdf',
                'is_read' => false,
                'cover_text' => 'I am passionate about crafting visually appealing and accessible designs that provide meaningful user experiences.',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
        ];

        Career_Apply::insert($careerApplications);
    }
}
