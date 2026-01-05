using Buoi1.Models;
using Microsoft.AspNetCore.Mvc;

namespace Buoi1.Controllers
{
    public class NhaSanXuatController : Controller
    {
        QLBHContext db = new QLBHContext();
        public IActionResult Index()
        {
            return View(db.Nhasanxuats);
        }
		[HttpGet]
		public ActionResult them()
		{
			return View();
		}
		[HttpPost]
		public ActionResult them(Nhasanxuat n)
		{
			db.Nhasanxuats.Add(n);
			db.SaveChanges();
			return RedirectToAction("Index");
		}
	}
}
