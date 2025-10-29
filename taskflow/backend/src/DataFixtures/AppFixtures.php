<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Project;
use App\Entity\Task;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        // --------------------------
        // Admin User
        // --------------------------
        $user = new User();
        $user->setEmail('admin@taskflow.local');
        $user->setFullName('Admin User');
        $user->setRoles(['ROLE_ADMIN']);
        $user->setPassword($this->hasher->hashPassword($user, 'admin123'));
        $manager->persist($user);

        // --------------------------
        // Beispiel-Projekt
        // --------------------------
        $project = new Project();
        $project->setName('Beispiel Projekt');
        $project->setDescription('Dies ist ein Beispielprojekt für TaskFlow.');
        $project->setCreatedAt(new \DateTime());
        $manager->persist($project);

        // --------------------------
        // Tasks erstellen
        // --------------------------
        $statuses = ['open', 'in_progress', 'done'];

        for ($i = 1; $i <= 5; $i++) {
            $task = new Task();
            $task->setTitle("Task $i");
            $task->setDescription("Beschreibung für Task $i");
            $task->setStatus($statuses[array_rand($statuses)]);
            $task->setDueDate(new \DateTime("+$i days"));
            $task->setProject($project);
            $manager->persist($task);
        }

        // --------------------------
        // Daten in die Datenbank schreiben
        // --------------------------
        $manager->flush();
    }
}
