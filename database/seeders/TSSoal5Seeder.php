<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TSSoal5Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::insert("INSERT INTO ts_soal5s (pernyataan,soal,pilihan_a,pilihan_b,pilihan_c,pilihan_d,kunci_jawaban,is_question,is_active) VALUES
                (NULL, 'Steve : How do you go to fresh market ? </br> Ronnie : We ..... the bus to fresh market', 'Taken', 'Taking', 'Took', 'Take','D','Y','Y'),
                (NULL, 'When &#46&#46&#46 you &#46&#46&#46 a shower?', 'Do, took', 'Do, taken', 'Do, take', 'Do, taking', 'C','Y','Y'),
                (NULL, 'Tom and I ... together.', 'Don&#39;t surf', 'Do surfing', 'Do surfs', 'Don&#39;t surfing', 'A','Y','Y'),
                ('<b>Passage A</b><br><br>( 1 )&nbsp;&nbsp;&nbsp;&nbsp;Objective historians see their role as that of neutral judge, one who must never become an advocate or, worse, propagandist. Their conclusions should display the judicial qualities of balance and evenhandedness. As with the judiciary, these qualities require insulation from political considerations, and avoidance of partisanship or bias. Thus objective historians must purge themselves of external loyalties; their primary allegiance is to objective historical truth and to colleagues who share a commitment to its discovery.<br><br>( 2 )&nbsp;&nbsp;&nbsp;&nbsp;Central to the historians profession and scholarship has been the idea of objectivity. The assumptions upon which this ideal rests include a commitment to the reality of the past, a sharp separation between fact and value, and above all, a distinction between history and fiction. <br><br>( 3 )&nbsp;&nbsp;&nbsp;&nbsp;According to this ideal, historical facts are prior to and independent of interpretation: the value of and interpretation should be judged by how well it accounts for the fact that successive generation of historians have ascribed different meanings to past events does not mean, as relatives historians claim, that the events themselves lack fixed or absolute meanings.<br><br><b>Passage B</b><br><br>( 1 )&nbsp;&nbsp;&nbsp;&nbsp;Such arguments are often more faithful to the complexity of historical interpretation - more faithful even to the irreducible plurality of human perspectives - than exits that abjure position - taking altogether. The powerful argument is the highest fruit of the kind of thinking I would call objective, and in it neutrality plays no part. Authentic objectivity bears no resemblance to the television newscasters mechanical gesture of allocating the same number of second to both sides of a question, editorially splitting the difference between them, irrespective of their perceived.<br><br>( 2 )&nbsp;&nbsp;&nbsp;The very possibility of historical scholarship as an enterprise distinct from propaganda requires of its practitioners that self-discipline that enables them to do such things as abandon wishful thinking, assimilate bad news, and discard pleasing interpretations that fail elementary tests of evidence and logic. <br><br>( 3 )&nbsp;&nbsp;&nbsp;&nbsp;Yet objectivity, for the historian, should not be confused with neutrality. Objectivity is perfectly compatible with strong political commitment. The objective thinker does not value detachment as an end in itself but only as an indispensable means of achieving deeper understanding. In historical scholarship, the idea of objectivity is most compellingly embodied in the powerful argument - one that reveals by its every twist and turn its very respectful appreciation of the alternative arguments it rejects. Such a text attains power precisely because its author has managed to suspend momentarily his or her own perceptions so as to anticipate and take into account objections and alternative constructions-not those of straw men, but those that truly issue from the rivals position, understood as sensitively and stated as eloquently as the rival could desire. To mount a telling attack on a position, one must first inhabit it. Those so habituated to their customary intellectual abode that they cannot even explore others can never be persuasive to anyone but fellow habitues.', 'The passage A above have been placed in a random order. Put them in correct order.', '1,2,3', '2,3,1', '3,2,1', '2,1,3', 'B','Y','Y'),
                (NULL, 'The passage B above have been placed in a random order. Put them in correct order', '1,2,3', '2,3,1', '3,2,1', '2,1,3', 'B','Y','Y'),
                (NULL, 'Both passages identify which one of the following as a historical research', 'The historian&#39;s willingness to answer in detail all possible objections that might be made against his or her interpretation', 'The historian&#39;s willingness to employ methodologies favored proponents of competing vies when evaluating evidence.', 'The historian&#39;s willingness to accord respectful consideration to rival interpretation', 'The historian&#39;s willingness to relinquish favored interpretations in light of the discovery of facts inconsistent with them', 'D','Y','Y'),
                (NULL,'My uncle .... To the pub every night','Go','Goes','Gone','Went','B','N','Y');
        ");
    }
}