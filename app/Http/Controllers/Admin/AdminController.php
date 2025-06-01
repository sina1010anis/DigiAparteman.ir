<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\Licence;
use App\Http\Requests\BodyRequest;
use App\Http\Requests\EditAdmin;
use App\Http\Requests\EditUserInAdmin;
use App\Http\Requests\IdRequest;
use App\Http\Requests\LicRequest;
use App\Http\Requests\LoginUser;
use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\NewArtInAdmin;
use App\Http\Requests\NewCommentTiketReuqest;
use App\Models\Admin;
use App\Models\Articel;
use App\Models\CommentTiket;
use App\Models\CRM;
use App\Models\DocumentZarinpal;
use App\Models\IndexFooterLicence;
use App\Models\Key;
use App\Models\MenuAdmin;
use App\Models\Plane;
use App\Models\Support;
use App\Models\SupportChat;
use App\Models\Tiket;
use App\Models\User;
use App\Models\World;
use App\Repo\Admin\GetAdmin;
use App\Repo\CheckInWorld\Has;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\System\UploadFile;
use App\Repo\User\CreateCodeMobile;
use App\Repo\User\SendEditLinkZarin;
use App\Repo\User\SendMessageReplySupport;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Str;

use function Ramsey\Uuid\v1;

class AdminController extends Controller
{

    use RedirectRequest;

    public function editLicence($token, $id, LicRequest $lic)
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        if (HasCost::check($id, IndexFooterLicence::class)) {

            $licence = IndexFooterLicence::find($id);

            $licence->update(['title' => $lic->title, 'body' => $lic->body]);

            return $this->redirectBackEditOk();

        }

        return $this->redirectBackError();

    }

    public function editKey($token, $id, LicRequest $lic)
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        if (HasCost::check($id, Key::class)) {

            $licence = Key::find($id);

            $licence->update(['title' => $lic->title, 'body' => $lic->body]);

            return $this->redirectBackEditOk();

        }

        return $this->redirectBackError();

    }

    public function newLicence($token, LicRequest $lic)
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        IndexFooterLicence::create([
            'title' => $lic->title,
            'body' => $lic->body,
        ]);

        return $this->redirectBackNewOk();

    }

    public function newKey($token, LicRequest $lic)
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        Key::create([
            'title' => $lic->title,
            'body' => $lic->body,
        ]);

        return $this->redirectBackNewOk();

    }

    public function deleteLicence($token, $id, DeleteForId $delete)
    {


        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        if (HasCost::check($id, IndexFooterLicence::class)) {

            $delete->delete(IndexFooterLicence::class, $id);

            return $this->redirectBackDeleteOk();

        }

        return $this->redirectBackError();


    }

    public function deleteKey($token, $id, DeleteForId $delete)
    {


        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        if (HasCost::check($id, Key::class)) {

            $delete->delete(Key::class, $id);

            return $this->redirectBackDeleteOk();

        }

        return $this->redirectBackError();


    }

    public function showAdmin($token, EditAdmin $request)
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        $new_password = $request->p_n;

        $local_password = $request->p_l;

        $new_user = $request->u_n;

        $local_user = $request->u_l;

        $has_admin = Admin::where(['username' => md5($local_user), 'password' => md5($local_password)])->exists();


        if ($has_admin) {

            $new_token = md5(str()->password(25));

            Admin::whereId(1)->update(['username' => md5($new_user), 'password' => md5($new_password), 'token' => $new_token]);

            admin()->logout();

            return [$new_token, $new_user, $new_password];

        } else {

            return '404';

        }

        return false;

    }

    public function showKeys($token)
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        $menus = MenuAdmin::get();

        $keys = Key::latest('id')->get();

        return view('admin.keys', compact('menus', 'keys'));

    }

    public function showLogin($token)
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        $menus = MenuAdmin::get();

        $admin = Admin::find(1);

        return view('admin.login_admin', compact('menus', 'admin'));

    }

    public function showLicence()
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        $menus = MenuAdmin::get();

        $licences = IndexFooterLicence::all();

        return view('admin.licence', compact('menus', 'licences'));
    }

    public function newCRM($token, Request $request)
    {

        CRM::create([
            'name' => $request->name,
            'mobile' => $request->mobile,
            'age' => $request->age,
            'address' => $request->address,
            'home_size' => $request->home_size,
            'problem' => $request->problem,
        ]);

        return $this->redirectBackNewOk();

    }

    public function showCRM()
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        $menus = MenuAdmin::get();

        $crms = CRM::latest('id')->get();

        return view('admin.crm', compact('menus', 'crms'));

    }

    public function downloadFile($toekn, $id, $patch)
    {

        return Storage::download('zarin/'.$id.'/'.$patch);

        return $this->redirectBackError();

    }

    public function getArticleScript($token, $id)
    {

        try{

            if (HasCost::check($id, Articel::class)) {

            return (Articel::find($id));

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function getArticleMeta($token, $id)
    {

        try{

            if (HasCost::check($id, Articel::class)) {

            return (Articel::find($id))->meta;

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function editArticleStatus($token, $id)
    {

        try{

            if ( HasCost::check($id, Articel::class)) {

                $art = Articel::find($id);

                $art->update(['status' => ($art->status) ? 0 : 1]);

                return $this->redirectBackDeleteOk();
            }

            throw new Exception('Error');


        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function newArticle(/*NewArtInAdmin*/ Request $request)
    {

        try{

            Articel::create([
                'title' => $request->title,
                'status' => 0,
                'script' => '<p>در انتظار ایجاد</p>',
                'slug' => str()->slug($request->title),
                'body' => '<p>new Articel</p>',
                'category_articel_id' => $request->category_id,
                'image' => UploadFile::upload($request, 'img_cost', 'articels'),
            ]);

            return redirect()->back()->with('ok_create_cost', 'هزینه با موفقیت ساخته شد.');

        }catch(Exception $e){

            dd($e->getMessage());

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }

    }

    public function editArticleDelete($toekn, $id, DeleteForId $delete)
    {

        try{

            if ( HasCost::check($id, Articel::class)) {

                $art = Articel::find($id);

                $delete->deleteFile($art->image)->delete(Articel::class, $art->id);

                return $this->redirectBackDeleteOk();
            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }


    }

    public function editArticleAll($token, $id, Request $request)
    {

        try{

            if (HasCost::check($id, Articel::class)) {

                $art = Articel::find($id);

                $art->update(['category_articel_id' => $request->category, 'title' => $request->title, 'slug' => str()->slug($request->title)]);

                return $this->redirectBackEditOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function editArticleBody($token, $id, Request $request)
    {

        try{

            if (HasCost::check($id, Articel::class)) {

                $art = Articel::find($id);

                switch ($request->data) {

                    case 'body':
                        return $art->update(['body' => $request->body]);
                    break;
                    case 'script':
                        return $art->update(['script' => $request->body]);
                    break;
                    case 'meta':
                        return $art->update(['meta' => $request->body]);
                    break;
                }

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function getArticleBody($token, $id)
    {

        try{

            if (HasCost::check($id, Articel::class)) {

            return (Articel::find($id))->body;

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function editRequestZarin($token, $id, Request $request)
    {

        if (HasCost::check($id, DocumentZarinpal::class)) {

            $zarin = DocumentZarinpal::find($id);

            $zarin->update(['status' => $request->status, 'body' => $request->body]);

            SendEditLinkZarin::send($zarin->user->mobile);

            return $this->redirectBackEditOk();

        }

        return $this->redirectBackError();

    }

    public function showArticle($token)
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        $menus = MenuAdmin::get();

        $arts = Articel::latest('id')->get();

        return view('admin.arts', compact('menus', 'arts'));

    }

    public function getDataPlane($token, $id)
    {
        try{

            if (HasCost::check($id, Plane::class)) {

                return Plane::find($id);

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return false;

        }
    }

    public function getDataWorld($token, $id)
    {
        try{

            if (HasCost::check($id, World::class)) {

                return World::find($id);

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return false;

        }
    }

    public function editDataPlane($token, $id, Request $request)
    {

        try{

            if (HasCost::check($id, Plane::class)) {

                $user = Plane::find($id);

                $user->update(['name'=> $request->name, 'price'=> $request->price]);

                return redirect()->route('admin.plane', ['token' => myAdmin()->token])->with('ok_create_cost', ' داده با موفقیت ویرایش شد .');

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return redirect()->route('admin.plane', ['token' => myAdmin()->token])->with('error_page', 'خطای رخ داده.');

        }

    }

    public function editDataUser($token, $id, EditUserInAdmin $request)
    {

        try{

            if (HasCost::check($id, User::class)) {

                $user = User::find($id);

                $user->update(['mobile'=> $request->mobile, 'name'=> $request->name]);

                return redirect()->route('admin.user', ['token' => myAdmin()->token])->with('ok_create_cost', ' داده با موفقیت ویرایش شد .');

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return redirect()->route('admin.user', ['token' => myAdmin()->token])->with('error_page', 'خطای رخ داده.');

        }

    }

    public function getDataUser($token, $id)
    {

        try{

            if (HasCost::check($id, User::class)) {

                return User::find($id);

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return false;

        }


    }

    public function planePanel()
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        $menus = MenuAdmin::get();

        $planes = Plane::latest('id')->get();

        return view('admin.plane', compact('menus', 'planes'));

    }

    public function showRequestZarin()
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        $menus = MenuAdmin::get();

        $zarins = DocumentZarinpal::latest('id')->get();

        return view('admin.zarin', compact('menus', 'zarins'));

    }

    public function worldPanel()
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        $menus = MenuAdmin::get();

        $worlds = World::latest('id')->get();

        return view('admin.world', compact('menus', 'worlds'));

    }

    public function userPanel($token)
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        $menus = MenuAdmin::get();

        $users = User::latest('id')->get();

        return view('admin.user', compact('menus', 'users'));

    }

    public function login($token, Request $request)
    {

        if ($token != myAdmin()->token) {
            abort(404);
        }

        if (!admin()->check()) {

            return view('admin.login', ['menus' => []]);

        }

        return redirect()->route('admin.panel', ['token' => myAdmin()->token]);

    }


    public function panel($token, LoginUserRequest $request)
    {

        $admin = Admin::where(['username' => md5($request->username), 'password' => md5($request->password), 'token' => $token])->exists();

        if ($admin and !admin()->check()) {

            admin()->login(['username' => md5($request->username), 'password' => md5($request->password)]);

            return redirect()->route('admin.panel', ['token' => myAdmin()->token]);

        }

        abort(404);

    }

    public function showPanel()
    {

        if (!admin()->check()) {

            return redirect()->route('admin.login', ['token' => myAdmin()->token])->with('error_page', 'خطای اعتباری');

        }

        $menus = MenuAdmin::get();

        return view('admin.panel', compact('menus'));

    }

    public function helpPanel($token)
    {

        $helps = Support::oldest('status')->get();

        $menus = MenuAdmin::get();

        return view('admin.help', compact('helps', 'menus'));

    }

    public function helpPanelPrivate()
    {

        $helps = Tiket::get();

        $menus = MenuAdmin::get();

        return view('admin.tiket', compact('helps', 'menus'));

    }

    public function chatPublic($token, IdRequest $request)
    {

        try{

            $datas = SupportChat::where('support_id', $request->id)->latest('id')->get();

            return $datas;

        }catch(Exception $e){

            return false;

        }

    }

    public function tiketPublic($token, IdRequest $request)
    {

        try{

            $datas = CommentTiket::where('tiket_id', $request->id)->latest('id')->get();

            return $datas;

        }catch(Exception $e){

            return false;

        }

    }

    public function newChatPublic($token, $id, BodyRequest $request)
    {

        try{

            SupportChat::create([

                'body' => $request->body,

                'support_id' => $id,

                'mode' => 'admin'


            ]);

            $support = Support::find($id);

            $support->update(['status' => 'admin']);

            SendMessageReplySupport::send($support->mobile);

            return $this->redirectBackNewOk();

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }



     public function newTiketPublic($toekn, $id, NewCommentTiketReuqest $request)
    {

        try{


            $comment_tiket = CommentTiket::create([
                'body' => $request->body,
                'image' => UploadFile::upload($request, 'image_1', 'tikets'),
                'tiket_id' => $id,
                'from' => 'admin'
            ]);

            SendMessageReplySupport::send($comment_tiket->tiket->user->mobile);

            return $this->redirectBackNewOk();

            throw new Exception('Error');

        }catch(Exception $e){

            dd($e->getMessage());

            return $this->redirectBackError();

        }

    }
}
