-- Fenou Higbé — calendrier du Tour 2027 (affiche officielle).
-- À exécuter une fois dans Supabase → SQL Editor.
-- N'ajoute une étape que si elle n'existe pas déjà (même ville, même date de début).
-- Le Gala des FenouLoves et « Consommons local » (dates à préciser) ne sont pas
-- des étapes du marché : ils figurent seulement sur la page « À venir ».

insert into public.editions (ville, date_debut, date_fin, statut, description, ordre)
select v.ville, v.date_debut, v.date_fin, 'a_venir', v.description, v.ordre
from (values
  ('Bohicon', date '2027-01-11', date '2027-01-17', null, 9),
  ('Lokossa', date '2027-02-25', date '2027-02-28', null, 10),
  ('Porto-Novo', date '2027-03-25', date '2027-03-28', null, 11),
  ('Ouidah', date '2027-04-29', date '2027-05-02', null, 12),
  ('Abomey', date '2027-07-08', date '2027-07-11', null, 13),
  ('Cotonou', date '2027-08-24', date '2027-08-29', 'Grand Fenou Higbé, 5ème édition — le rendez-vous phare de l''année.', 14),
  ('Sèmè', date '2027-12-22', date '2027-12-26', null, 15)
) as v (ville, date_debut, date_fin, description, ordre)
where not exists (
  select 1 from public.editions e
  where e.ville = v.ville and e.date_debut = v.date_debut
);
