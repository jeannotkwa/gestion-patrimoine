<?php
namespace App\DataFixtures;


use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Category;
use App\Entity\TypeDeBien;
use App\Entity\User;
use App\Entity\Bien;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;


class AppFixtures extends Fixture
{
private UserPasswordHasherInterface $hasher;


public function __construct(UserPasswordHasherInterface $hasher)
{
$this->hasher = $hasher;
}


public function load(ObjectManager $manager)
{
$cat = new Category();
$cat->setName('Logement');
$manager->persist($cat);


$type = new TypeDeBien();
$type->setName('Appartement');
$manager->persist($type);


$admin = new User();
$admin->setEmail('admin@example.local');
$admin->setRoles(['ROLE_ADMIN']);
$admin->setPassword($this->hasher->hashPassword($admin, 'adminpass'));
$manager->persist($admin);


$bien = new Bien();
$bien->setTitre('Immeuble central');
$bien->setWkt('POINT(15 -4)');
$bien->setCategory($cat);
$bien->setType($type);
$manager->persist($bien);


$manager->flush();
}
}