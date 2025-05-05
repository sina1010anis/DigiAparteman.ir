<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Http\Requests\BodyRequest;
use App\Http\Requests\IdRequest;
use App\Http\Requests\ImageRequest;
use App\Models\Articel;
use App\Models\CategoryArticel;
use App\Models\FAQ;
use App\Models\HelpBody;
use App\Models\HelpMenu;
use App\Models\HelpSubMenu;
use App\Models\IndexAbout;
use App\Models\IndexAboutEnd;
use App\Models\IndexItem;
use App\Models\IndexItemBody;
use App\Repo\Core\AI\IndexAI;
use App\Repo\Cost\HasCost;
use App\Repo\Redirect\RedirectRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class IndexController extends Controller
{

    use RedirectRequest;

    public function AIIndex(BodyRequest $request)
    {
        return IndexAI::makeIndex($request->body);
    }

    public function testFunc()
    {

        print_r(IndexAI::makeIndex("چرا باید بین رقبا نرم افزاردی جتال آپارتنامن رو استفاده کنم؟"));

    }

    public function showAlert()
    {

        $hash = md5(dataIndexAlert()->title);

        if (session()->has('alert_digi_aparteman')) {

            if (session()->get('alert_digi_aparteman') == $hash) {

                return abort(404);

            }

        }

        session()->put('alert_digi_aparteman', $hash);

        return true;



    }

    public function FAQS()
    {

        $FAQs = FAQ::oldest('id')->get();

        return view('index.page.faq', ['faqs' => $FAQs]);

    }

    public function showItem(IndexItem $id)
    {

        $body = IndexItemBody::where('index_item_id', $id->id)->first();

        return view('index.page.item', ['body' => $body]);

    }

    public function index()
    {

        return view('index.page.index');

    }

    public function upload(Request $request)
    {
        $file = collect($request->allFiles())->first();

        if (!$file || !$file->isValid()) {
            return response()->json(['error' => 'فایل معتبر نیست.'], 422);
        }

        $validator = Validator::make(['file' => $file], [
            'file' => 'required|file|mimes:jpeg,jpg,png,gif|max:5120'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()->all()
            ], 422);
        }

        $filename = time() . '_' . Str::random(10) . Str::password(35, symbols:false) . '.' . $file->getClientOriginalExtension();

        $file->storeAs('temp', $filename);

        return response()->json([
            'success' => true,
            'fileName' => $filename,
            'path' => 'temp/' . $filename,
        ]);
    }

    public function pageAbute()
    {

        if (!isset($_GET['index'])) {

            return redirect()->route('index.index');

        }

        $abouts = IndexAbout::oldest('id')->get();

        $ends = IndexAboutEnd::oldest('id')->get();

        return view('index.page.about', compact('abouts', 'ends'));

    }

    public function pageArticle()
    {

        if (!isset($_GET['index'])) {

            return redirect()->route('index.index');

        }

        $articels = Articel::latest('id')->where('status', 1)->paginate(10)->appends(['index' => 'true']);

        return view('index.page.article', compact('articels'));

    }

    public function showArticle(Articel $slug)
    {

        if ($slug->status) {

            return view('index.page.show_articel', ['data' => $slug]);

        }

        return abort(404);

    }

    public function pageHelp(HelpSubMenu $help)
    {

        $menus = HelpMenu::oldest('id')->get();

        return view('index.page.help', compact('menus', 'help'));

    }

    public function searchHelp(Request $request)
    {

        if ($request->ajax() and !empty($request->data) ) {

            return HelpSubMenu::where('name', 'LIKE', '%'.$request->data.'%')->get();

        }

    }

    public function searchArticle(Request $request)
    {

        if ($request->ajax() and !empty($request->data) ) {

            return Articel::where('title', 'LIKE', '%'.$request->data.'%')->where('status', 1)->get();

        }

    }

    public function catogoryArticle(IdRequest $request)
    {

        if ($request->ajax() and HasCost::check($request->id, CategoryArticel::class)) {

        return Articel::where(['category_articel_id'=> $request->id, 'status' => 1])->get();

        }

    }
}
