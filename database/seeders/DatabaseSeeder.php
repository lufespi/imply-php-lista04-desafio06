<?php

namespace Database\Seeders;

use App\Domain\Post\PostStatus;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Criar usuários
        $user1 = User::create([
            'name' => 'João Silva',
            'email' => 'joao@example.com',
            'password' => Hash::make('senha12345'),
        ]);

        $user2 = User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@example.com',
            'password' => Hash::make('senha12345'),
        ]);

        $user3 = User::create([
            'name' => 'Pedro Oliveira',
            'email' => 'pedro@example.com',
            'password' => Hash::make('senha12345'),
        ]);

        // Criar posts publicados
        $post1 = Post::create([
            'title' => 'Introdução ao Laravel',
            'content' => 'Laravel é um framework PHP moderno e elegante para desenvolvimento web. Neste post, vamos explorar suas principais características.',
            'author_id' => $user1->id,
            'status' => PostStatus::PUBLISHED,
        ]);

        $post2 = Post::create([
            'title' => 'Docker e Containers',
            'content' => 'Docker revolucionou a forma como desenvolvemos e implantamos aplicações. Aprenda os conceitos básicos de containerização.',
            'author_id' => $user2->id,
            'status' => PostStatus::PUBLISHED,
        ]);

        $post3 = Post::create([
            'title' => 'APIs RESTful',
            'content' => 'REST é um estilo arquitetural para desenvolvimento de web services. Vamos entender seus princípios fundamentais.',
            'author_id' => $user1->id,
            'status' => PostStatus::PUBLISHED,
        ]);

        // Criar posts em draft
        Post::create([
            'title' => 'PostgreSQL Avançado',
            'content' => 'Este post ainda está em desenvolvimento. Em breve teremos conteúdo sobre recursos avançados do PostgreSQL.',
            'author_id' => $user3->id,
            'status' => PostStatus::DRAFT,
        ]);

        // Criar post arquivado
        $archivedPost = Post::create([
            'title' => 'Conteúdo Antigo',
            'content' => 'Este post foi arquivado e não aceita mais comentários.',
            'author_id' => $user2->id,
            'status' => PostStatus::ARCHIVED,
        ]);

        // Criar comentários
        Comment::create([
            'post_id' => $post1->id,
            'author_id' => $user2->id,
            'content' => 'Excelente artigo! Laravel realmente facilita muito o desenvolvimento.',
        ]);

        Comment::create([
            'post_id' => $post1->id,
            'author_id' => $user3->id,
            'content' => 'Concordo! A documentação do Laravel é muito boa também.',
        ]);

        Comment::create([
            'post_id' => $post2->id,
            'author_id' => $user1->id,
            'content' => 'Docker é essencial para desenvolvimento moderno. Ótimo post!',
        ]);

        Comment::create([
            'post_id' => $post3->id,
            'author_id' => $user2->id,
            'content' => 'REST é fundamental para APIs. Conteúdo muito útil!',
        ]);

        $this->command->info('✅ Seeders executados com sucesso!');
        $this->command->info('');
        $this->command->info('🔐 Usuários criados:');
        $this->command->info('   - joao@example.com / senha12345');
        $this->command->info('   - maria@example.com / senha12345');
        $this->command->info('   - pedro@example.com / senha12345');
        $this->command->info('');
        $this->command->info('📝 Posts criados:');
        $this->command->info('   - 3 posts publicados');
        $this->command->info('   - 1 post em draft');
        $this->command->info('   - 1 post arquivado');
        $this->command->info('');
        $this->command->info('💬 Comentários criados: 4');
    }
}
