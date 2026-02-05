<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

use Faker\Factory;

use App\Entity\Cat;
use App\Entity\Task;
use App\Entity\User;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        //5 catégories
        $categories = [];
        for($i=0; $i<5; $i++){
            $cat = new Cat();
            $cat->setNameCat($faker->unique()->word());
            $manager->persist($cat);
            array_push($categories, $cat);
        }

        //5 users
        $users=[];
        for($i=0; $i<5; $i++){
            $user = new User();
            $user->setNameUser($faker->lastname())
                ->setFirstNameUser($faker->firstname())
                ->setLoginUser($faker->unique()->word())
                ->setMdpUser($faker->password());
            $manager->persist($user);
            array_push($users,$user);
        }

        //10 Task
        for($i=0; $i<10; $i++){
            $task = new Task();
            $task->setNameTask($faker->word())
                ->setContentTask($faker->paragraph())
                ->setDateTask(new \DateTimeImmutable())
                ->setUser($users[rand(0, sizeof($users) - 1)])
                ->setCat($categories[rand(0, sizeof($categories) - 1)]);
            $manager->persist($task);
        }

        $manager->flush();
    }
}
