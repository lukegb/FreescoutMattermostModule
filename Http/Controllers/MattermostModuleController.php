<?php

namespace Modules\Mattermost\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use App\Mailbox;
use Modules\Mattermost\Entities\MattermostSettings;

class MattermostModuleController extends Controller
{
    protected function settingsForMailboxOrNew($mailbox_id) {
        return MattermostSettings::firstOrNew(["mailbox_id" => $mailbox_id], [
            "mailbox_id"   => $mailbox_id,
            "enabled"      => false,
            "include_body" => true,
            "webhook_url"  => "",
            "channel"      => "",
        ]);
    }

    public function settings($mailbox_id) {
        $mailbox = Mailbox::findOrFail($mailbox_id);
        $settings = $this->settingsForMailboxOrNew($mailbox_id);

        return view('mattermost::settings', [
            'mailbox'   => $mailbox,
            'settings'  => $settings
        ]);
    }

    public function saveSettings($mailbox_id, Request $request) {
        $mailbox = Mailbox::findOrFail($mailbox_id);
        $settings = $this->settingsForMailboxOrNew($mailbox_id);

        $settings->enabled = isset($_POST['enabled']);
        $settings->include_body = isset($_POST['include_body']);
        $settings->webhook_url = $request->input("webhook_url") ?? "";
        $settings->channel = $request->input("channel") ?? "";

        if (isset($_POST['test'])) {
            $fakeConversation = new \App\Conversation();
            $fakeConversation->id = 0;
            $fakeConversation->subject = 'This is a test of the Mattermost FreeScout module';

            $fakeThread = new \App\Thread();
            $fakeThread->body = '<p>Hello <b>world</b></p><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec magna interdum, posuere ex interdum, semper justo. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas condimentum porta risus sed viverra. Nullam eu magna augue. Nam posuere justo non malesuada semper. Sed rutrum felis ac efficitur consectetur. Donec velit urna, pellentesque sit amet volutpat non, luctus quis quam. Sed laoreet ut nisl ut vulputate. Vivamus mollis, lectus vitae porta auctor, urna odio dignissim lacus, vel sagittis mauris ipsum sed turpis. Mauris efficitur mattis pulvinar. Suspendisse non sapien sodales, suscipit nulla eget, consequat lectus. Curabitur pellentesque, quam nec vehicula tempor, libero odio semper felis, vitae pellentesque nulla tortor in quam. Vivamus commodo mauris nec sollicitudin ornare. Suspendisse faucibus eu lacus sit amet sollicitudin.</p><p>Integer sodales dui et lorem efficitur iaculis. Sed imperdiet augue sit amet porta sodales. Mauris commodo quam sem, eget dictum velit iaculis eu. Duis at ex id urna semper gravida sagittis sed est. Nullam at consequat nisl, a euismod dui. Phasellus vestibulum mauris nisi, id consequat metus luctus sed. Sed ornare eleifend nisi sed interdum. Aliquam erat metus, gravida et ullamcorper in, vestibulum eu enim. Praesent ut erat dictum, aliquam libero non, laoreet urna. Curabitur ipsum mauris, gravida ac sapien id, euismod viverra ligula. Pellentesque aliquet nisl vitae blandit interdum. Duis est tellus, rhoncus vel dui nec, dictum pulvinar odio.</p><p>Etiam ornare placerat enim, nec posuere nibh consectetur nec. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Suspendisse potenti. In hac habitasse platea dictumst. Duis urna purus, cursus ac congue a, volutpat quis odio. Nam rhoncus in mi vulputate porta. Sed sagittis lectus vel risus accumsan, sed condimentum massa molestie. In quis egestas risus. Ut dapibus bibendum nisl tempor gravida.</p><p>Etiam rutrum ultricies volutpat. Sed ac sagittis arcu. Aliquam ac risus sed lacus gravida tincidunt id eu sem. Curabitur imperdiet, mi sed ultrices efficitur, mauris sem tristique augue, ac lacinia tellus nisi non dolor. Morbi luctus congue enim, at scelerisque diam porttitor sit amet. Duis gravida metus a dui tristique, at placerat tortor condimentum. In sollicitudin ornare tortor, sed egestas tellus maximus sed. In id turpis eget tellus venenatis congue vitae quis nunc. Ut accumsan egestas risus nec vulputate. Etiam interdum a eros quis maximus. Sed pellentesque tincidunt nisi et sagittis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Sed efficitur massa diam, eu convallis est mollis eget. Suspendisse sodales non justo eu ultricies. Donec vulputate nibh eu risus suscipit tincidunt. Mauris vitae eros sit amet leo porttitor dapibus.</p><p>Phasellus aliquet pellentesque ex quis sagittis. Integer sagittis bibendum mi, at malesuada ex. Etiam nec interdum mauris. Proin convallis blandit ultrices. Nam cursus suscipit magna in rhoncus. Phasellus sed vestibulum quam, gravida rhoncus nulla. Integer fringilla ex ipsum, eu ullamcorper mauris gravida sit amet. Integer ut ipsum ut elit dignissim consequat. Integer eget augue iaculis sapien rhoncus porta ac ac massa. Quisque faucibus, nunc sit amet sodales auctor, nisl arcu congue erat, at dictum est velit at enim. Etiam interdum justo magna, quis commodo odio hendrerit id. Nullam nec nulla arcu.</p><p>Curabitur at neque est. Vivamus arcu velit, eleifend quis lectus a, tempus convallis risus. Sed eget bibendum turpis, ut rhoncus velit. Aliquam accumsan consequat tortor, iaculis tincidunt ex venenatis a. Vivamus eget euismod turpis, a congue turpis. Vivamus in sodales dui. Sed pulvinar felis ante, quis euismod ligula vulputate in. Morbi vitae fermentum arcu. In urna enim, porttitor sed commodo vel, accumsan quis tellus. Fusce bibendum gravida efficitur. Aenean scelerisque mollis iaculis. Duis vitae nisl urna. Etiam nec massa dolor. Sed eget ligula ornare, finibus odio nec, convallis elit.</p><p>Aliquam efficitur nec arcu ut placerat. Aliquam erat volutpat. Nunc viverra tempus odio, ac interdum tellus egestas quis. Phasellus blandit feugiat tempor. Vestibulum in tellus augue. Etiam luctus ante tincidunt ex gravida maximus. Vivamus a libero non mauris imperdiet fermentum. Quisque quis placerat ipsum, at efficitur ex. Curabitur turpis sapien, aliquam ut convallis id, tempor tincidunt orci. Vivamus efficitur pellentesque placerat.</p>';

            $fakeCustomer = new \App\Customer();
            $fakeCustomer->id = 1;
            $fakeCustomer->first_name = 'John';

            $settings->sendNewConversationEvent($fakeConversation, $fakeThread, $fakeCustomer);
            return view('mattermost::settings', [
                'mailbox'   => $mailbox,
                'settings'  => $settings
            ]);
        }

        $settings->save();

        return redirect()->route('mattermost.settings', ['mailbox_id' => $mailbox_id]);
    }
}
