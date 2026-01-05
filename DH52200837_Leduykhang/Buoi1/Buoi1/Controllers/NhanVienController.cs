using Buoi1.Models;
using Microsoft.AspNetCore.Mvc;

namespace Buoi1.Controllers
{
	public class NhanVienController : Controller
	{
		QLBHContext db = new QLBHContext();
		public IActionResult Index()
		{
			return View(db.Nhanviens);
		}
		[HttpGet]
		public ActionResult them()
		{
			return View();
		}
		[HttpPost]
		public ActionResult them(Nhanvien n)
		{
			db.Nhanviens.Add(n);
			db.SaveChanges();
			return RedirectToAction("Index");
		}
	}
}
